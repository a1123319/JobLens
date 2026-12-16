# 將由main.py爬蟲的公視新聞上傳至資料庫

import glob
import json
import re
from datetime import datetime
import pymysql
import sys

# ── Config ──────────────────────────────────────────────────────────────────
DB_CONFIG = {
    "host":     "localhost",
    "port":     3306,
    "user":     "root",
    "password": "",
    "database": "joblens",
}

JSON_PATTERN = "news-*.json"   # glob pattern for your JSON files

# ── Helpers ──────────────────────────────────────────────────────────────────
def make_id(href: str) -> str:
    if match := re.match(r"^https:\/\/news\.pts\.org\.tw\/article\/(\d+)\/?$", href):
        return int(match.group(1))
    else:
        raise ValueError(f"Failed to find ID in {href}")
def parse_dt(value: str | None):
    """Parse ISO-8601 datetime string; return None if missing."""
    if not value:
        return None
    return datetime.fromisoformat(value).strftime("%Y-%m-%d %H:%M:%S")

# ── Main ─────────────────────────────────────────────────────────────────────
def upsert_articles(cur, records: list[dict]):
    sql = r"""
        INSERT INTO pnn (Id, Title, Text, PublishedTime, UpdatedTime, ThumbnailUrl, Url)
        VALUES (%s, %s, %s, %s, %s, %s, %s)
    """

    rows = [
        (
            make_id(r["href"]),
            r["title"],
            r["text"],
            parse_dt(r.get("published-date")),
            parse_dt(r.get("modified-date")),
            r["thumbnail"] if "thumbnail" in r else None,
            r["href"],
        )
        for r in records
    ]
    print(f"  {path}: {len(rows)} entries found")
    cur.executemany(sql, rows)
    return cur.rowcount

if __name__ == "__main__":
    if len(sys.argv) <= 1:
        i = input(f"Select all files from \"{JSON_PATTERN}\"? [y/N] ")

        if i.lower() == 'y':
            files = sorted(glob.glob(JSON_PATTERN))
        else:
            print("Terminated")
            sys.exit(0)

    files = sys.argv[1:]

    if not files:
        print(f"No files matched pattern: {JSON_PATTERN}")
        sys.exit(1)

    print(f"Found {len(files)} file(s).")

    conn = pymysql.connect(**DB_CONFIG)
    cur  = conn.cursor()

    total = 0
    for path in files:
        with open(path, encoding="utf-8") as f:
            data = json.load(f)

        if isinstance(data, dict):
            data = [data]

        count = upsert_articles(cur, data)
        total += count
        print(f"  {' ' * len(path)}  {count} rows upserted")

    conn.commit()
    print(f"\nDone. Total rows affected: {total}")

    cur.close()
    conn.close()