<?php
require "util.php";

$id = $_GET["id"] ?? null;
$category = "電機機械";
?>
<!DOCTYPE html>
<html lang="zh-TW" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobLens - <?= $category ?>供應鏈分析</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="script.js"></script>
    <script>
        const companySectors = fromCompanyDatabase(<?= json_encode(getCompanies($category)) ?>);
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+TC:wght@300;400;500;700&display=swap');
        body { font-family: 'Noto Sans TC', sans-serif; }
        .chart-container { position: relative; height: 300px; width: 100%; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">
    <?php nav($id) ?>
    <header id="banner"></header>

    <main class="container mx-auto px-4 py-8 space-y-12">
        <section id="supply-chain-overview" class="scroll-mt-24">
            <h3 class="text-2xl font-bold text-slate-800 mb-8 flex items-center gap-2">
                <span class="bg-cyan-500 w-2 h-8 rounded-full"></span> 供應鏈結構圖
            </h3>
            
            <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-8 pb-12 overflow-visible relative">
                <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-cyan-400 via-blue-500 to-purple-500 rounded-t-2xl"></div>
                
                <div id="main_electrical_machinery_panel" class="grid grid-cols-1 lg:grid-cols-2 gap-12 relative mb-12">
                    <div class="chain-col relative">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-8 h-8 rounded-full bg-cyan-100 text-cyan-600 flex items-center justify-center font-bold shadow-sm">1</div>
                            <h4 class="text-xl font-bold text-slate-700">上游</h4>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-6 border border-slate-200 h-full relative shadow-sm hover:shadow-md transition-shadow">
                            <div class="hidden lg:block absolute top-1/2 left-full w-12 h-1 bg-slate-300 z-0"></div>
                            <div class="hidden lg:block absolute top-1/2 -right-12 w-3 h-3 bg-slate-300 rounded-full transform translate-x-1/2 -translate-y-1/2 z-10 border-2 border-white"></div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 relative z-10">
                                <div onclick="toggleCompanyList(companySectors, '鋼鑄鐵元件', 'cyan')" class="cursor-pointer bg-white border border-slate-200 hover:border-cyan-400 hover:bg-cyan-50 rounded-lg p-5 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm min-h-24">
                                    <div class="w-10 h-10 rounded-full bg-cyan-50 text-cyan-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-cube"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700">鋼鑄鐵元件</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '傳動元件', 'cyan')" class="cursor-pointer bg-white border border-slate-200 hover:border-cyan-400 hover:bg-cyan-50 rounded-lg p-5 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm min-h-24">
                                    <div class="w-10 h-10 rounded-full bg-cyan-50 text-cyan-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-gears"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700">傳動元件</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '五金元件及零配件', 'cyan')" class="cursor-pointer bg-white border border-slate-200 hover:border-cyan-400 hover:bg-cyan-50 rounded-lg p-5 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm min-h-24">
                                    <div class="w-10 h-10 rounded-full bg-cyan-50 text-cyan-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-screwdriver-wrench"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700 leading-snug">五金元件及零配件</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '電控元件', 'cyan')" class="cursor-pointer bg-white border border-slate-200 hover:border-cyan-400 hover:bg-cyan-50 rounded-lg p-5 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm min-h-24">
                                    <div class="w-10 h-10 rounded-full bg-cyan-50 text-cyan-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-microchip"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700">電控元件</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '油空壓元件', 'cyan')" class="cursor-pointer bg-white border border-slate-200 hover:border-cyan-400 hover:bg-cyan-50 rounded-lg p-5 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm min-h-24">
                                    <div class="w-10 h-10 rounded-full bg-cyan-50 text-cyan-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-oil-can"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700">油空壓元件</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '機械設備之沖壓零組件', 'cyan')" class="cursor-pointer bg-white border border-slate-200 hover:border-cyan-400 hover:bg-cyan-50 rounded-lg p-5 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm min-h-24">
                                    <div class="w-10 h-10 rounded-full bg-cyan-50 text-cyan-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-stamp"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700 leading-snug">機械設備之沖壓零組件</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="chain-col">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-8 h-8 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center font-bold shadow-sm">2</div>
                            <h4 class="text-xl font-bold text-slate-700">下游</h4>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-6 border border-slate-200 h-full shadow-sm hover:shadow-md transition-shadow">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 relative z-10">
                                <div onclick="toggleCompanyList(companySectors, '金屬加工用機械', 'purple')" class="cursor-pointer bg-white border border-slate-200 hover:border-purple-400 hover:bg-purple-50 rounded-lg p-4 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-industry"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700 text-sm leading-snug">金屬加工用機械</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '手工具機', 'purple')" class="cursor-pointer bg-white border border-slate-200 hover:border-purple-400 hover:bg-purple-50 rounded-lg p-4 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-hammer"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700 text-sm leading-snug">手工具機</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '輸送機械及零配件', 'purple')" class="cursor-pointer bg-white border border-slate-200 hover:border-purple-400 hover:bg-purple-50 rounded-lg p-4 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-boxes-stacked"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700 text-sm leading-snug">輸送機械及零配件</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '自動販賣機', 'purple')" class="cursor-pointer bg-white border border-slate-200 hover:border-purple-400 hover:bg-purple-50 rounded-lg p-4 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-store"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700 text-sm leading-snug">自動販賣機</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '車用機械傳動設備及零配件', 'purple')" class="cursor-pointer bg-white border border-slate-200 hover:border-purple-400 hover:bg-purple-50 rounded-lg p-4 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-car"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700 text-sm leading-snug">車用機械傳動設備及零配件</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '冷凍空調設備及零件', 'purple')" class="cursor-pointer bg-white border border-slate-200 hover:border-purple-400 hover:bg-purple-50 rounded-lg p-4 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-snowflake"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700 text-sm leading-snug">冷凍空調設備及零件</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '機電系統工程', 'purple')" class="cursor-pointer bg-white border border-slate-200 hover:border-purple-400 hover:bg-purple-50 rounded-lg p-4 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-bolt"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700 text-sm leading-snug">機電系統工程</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '金屬加工處理', 'purple')" class="cursor-pointer bg-white border border-slate-200 hover:border-purple-400 hover:bg-purple-50 rounded-lg p-4 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-fire-burner"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700 text-sm leading-snug">金屬加工處理</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '專用機械', 'purple')" class="sm:col-span-2 cursor-pointer bg-white border border-slate-200 hover:border-purple-400 hover:bg-purple-50 rounded-lg p-5 transition-all flex items-center gap-4 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-cogs"></i>
                                    </div>
                                    <div>
                                        <h5 class="font-bold text-slate-700">專用機械</h5>
                                        <p class="text-xs text-slate-500 font-normal mt-1">（如紡織成衣生產用機械、食品飲料生產用機械、農林用機械等）</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-20 space-y-6 relative z-20">
                    <h4 class="text-xl font-bold text-slate-700 pl-4 border-l-4 border-cyan-500 flex items-center gap-2">
                        點擊上方圖表查看公司列表
                    </h4>
                    <div id="company-list"></div>
                </div>
            </div>
        </section>
    </main>

    <footer id="footer"></footer>
    <script>
        banner("<?= $category ?>產業供應鏈", "從上游元件到下游機械設備，全面透視電機機械產業鏈夥伴");
    </script>
</body>
</html>
