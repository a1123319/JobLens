# 爬蟲：104職缺

import os
from DrissionPage import Chromium, ChromiumOptions


def get_jobs_page_one(company_code):
    chrome = None
    try:
        options = ChromiumOptions()

        possible_paths = [
            r"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe",
            r"C:\Program Files\Microsoft\Edge\Application\msedge.exe"
        ]
        edge_path = next((p for p in possible_paths if os.path.exists(p)), None)

        if edge_path:
            options.set_browser_path(edge_path)

        chrome = Chromium(options)

        tab = chrome.latest_tab
        tab.listen.start(f"https://www.104.com.tw/api/companies/{company_code}/jobs" + r"($|\?)",
            is_regex=True,
            method="GET")

        tab.get(f"https://www.104.com.tw/company/{company_code}", timeout=5)

        dp = tab.listen.wait(timeout=3)

        if not dp:
            return []

        response = dp.response

        if response.status != 200:
            return []

        data = response.body
        list_obj = data.get("data", {}).get("list", {})

        all_jobs_raw = (
            list_obj.get("topJobs", []) +
            list_obj.get("normalJobs", [])
        )

        processed_jobs = []

        for job in all_jobs_raw:
            processed_jobs.append({
                "連結": job.get("jobUrl"),
                "職缺名稱": job.get("jobName"),
                "薪資": job.get("jobSalaryDesc"),
            })

        return processed_jobs

    except Exception as e:
        print(f"發生錯誤: {e}")
        return []

    finally:
        if chrome:
            chrome.quit()