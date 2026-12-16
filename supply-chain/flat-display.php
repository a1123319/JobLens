<!-- 「平面顯示器」的產業價值鏈地圖 -->

<?php
require "util.php";

$id = $_GET["id"] ?? null;
$category = "平面顯示器";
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
                
                <div id="main_flat_display_panel" class="grid grid-cols-1 lg:grid-cols-12 gap-12 relative mb-12">
                    <div class="chain-col relative lg:col-span-5">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-8 h-8 rounded-full bg-cyan-100 text-cyan-600 flex items-center justify-center font-bold shadow-sm">1</div>
                            <h4 class="text-xl font-bold text-slate-700">上游</h4>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-6 border border-slate-200 h-full relative shadow-sm hover:shadow-md transition-shadow">
                            <div class="hidden lg:block absolute top-1/2 left-full w-12 h-1 bg-slate-300 z-0"></div>
                            <div class="hidden lg:block absolute top-1/2 -right-12 w-3 h-3 bg-slate-300 rounded-full transform translate-x-1/2 -translate-y-1/2 z-10 border-2 border-white"></div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 relative z-10">
                                <div onclick="toggleCompanyList(companySectors, '化學品', 'cyan')" class="cursor-pointer bg-white border border-slate-200 hover:border-cyan-400 hover:bg-cyan-50 rounded-lg p-4 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-white text-cyan-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-flask"></i>
                                    </div>
                                    <div>
                                        <h5 class="font-bold text-slate-700">化學品</h5>
                                        <p class="text-xs text-slate-500 font-normal mt-0.5">（如光阻劑、靶材等）</p>
                                    </div>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '背光源', 'cyan')" class="cursor-pointer bg-white border border-slate-200 hover:border-cyan-400 hover:bg-cyan-50 rounded-lg p-4 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-cyan-50 text-cyan-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-lightbulb"></i>
                                    </div>
                                    <div>
                                        <h5 class="font-bold text-slate-700">背光源</h5>
                                        <p class="text-xs text-slate-500 font-normal mt-0.5">（發光二極體、冷陰極管）</p>
                                    </div>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '光罩', 'cyan')" class="cursor-pointer bg-white border border-slate-200 hover:border-cyan-400 hover:bg-cyan-50 rounded-lg p-4 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-cyan-50 text-cyan-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-layer-group"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700">光罩</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, 'ITO導電基板', 'cyan')" class="cursor-pointer bg-white border border-slate-200 hover:border-cyan-400 hover:bg-cyan-50 rounded-lg p-4 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-cyan-50 text-cyan-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-border-all"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700">ITO導電基板</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '塑膠框', 'cyan')" class="cursor-pointer bg-white border border-slate-200 hover:border-cyan-400 hover:bg-cyan-50 rounded-lg p-4 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-cyan-50 text-cyan-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-square"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700">塑膠框</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '稜鏡片', 'cyan')" class="cursor-pointer bg-white border border-slate-200 hover:border-cyan-400 hover:bg-cyan-50 rounded-lg p-4 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-cyan-50 text-cyan-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-diamond"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700">稜鏡片</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '擴散膜、增亮膜、導光板', 'cyan')" class="cursor-pointer bg-white border border-slate-200 hover:border-cyan-400 hover:bg-cyan-50 rounded-lg p-4 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-cyan-50 text-cyan-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-clone"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700 leading-snug">擴散膜、增亮膜、導光板</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '背光模組', 'cyan')" class="cursor-pointer bg-white border border-slate-200 hover:border-cyan-400 hover:bg-cyan-50 rounded-lg p-4 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-cyan-50 text-cyan-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-solar-panel"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700">背光模組</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '驅動IC', 'cyan')" class="cursor-pointer bg-white border border-slate-200 hover:border-cyan-400 hover:bg-cyan-50 rounded-lg p-4 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-cyan-50 text-cyan-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-microchip"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700">驅動IC</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '其他零組件', 'cyan')" class="cursor-pointer bg-white border border-slate-200 hover:border-cyan-400 hover:bg-cyan-50 rounded-lg p-4 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-cyan-50 text-cyan-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700">其他零組件</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="chain-col relative lg:col-span-4">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold shadow-sm">2</div>
                            <h4 class="text-xl font-bold text-slate-700">中游</h4>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-6 border border-slate-200 h-full relative shadow-sm hover:shadow-md transition-shadow flex flex-col justify-center">
                            <div class="hidden lg:block absolute top-1/2 left-full w-12 h-1 bg-slate-300 z-0"></div>
                            <div class="hidden lg:block absolute top-1/2 -right-12 w-3 h-3 bg-slate-300 rounded-full transform translate-x-1/2 -translate-y-1/2 z-10 border-2 border-white"></div>
                            <div class="flex flex-col gap-4 relative z-10">
                                <div class="bg-sky-100/80 border border-sky-200 rounded-xl p-4 shadow-sm">
                                    <div class="grid grid-cols-[1fr_auto_1fr] gap-3 items-stretch">
                                        <div onclick="toggleCompanyList(companySectors, '面板', 'blue')" class="cursor-pointer bg-white border border-slate-200 hover:border-blue-400 hover:bg-blue-50 rounded-lg p-6 text-center transition-all hover:-translate-y-1 shadow-sm flex flex-col items-center justify-center min-h-40">
                                            <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center text-xl mb-3">
                                                <i class="fa-solid fa-tv"></i>
                                            </div>
                                            <h5 class="font-bold text-slate-700 text-lg">面板</h5>
                                        </div>
                                        <div class="flex items-center text-slate-400" aria-hidden="true">
                                            <i class="fa-solid fa-chevron-right text-xl"></i>
                                        </div>
                                        <div onclick="toggleCompanyList(companySectors, '顯示器模組', 'blue')" class="cursor-pointer bg-white border border-slate-200 hover:border-blue-400 hover:bg-blue-50 rounded-lg p-6 text-center transition-all hover:-translate-y-1 shadow-sm flex flex-col items-center justify-center min-h-40">
                                            <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center text-xl mb-3">
                                                <i class="fa-solid fa-display"></i>
                                            </div>
                                            <h5 class="font-bold text-slate-700 text-lg leading-snug">顯示器<br>模組</h5>
                                        </div>
                                    </div>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '生產製程及檢測', 'blue')" class="cursor-pointer bg-white border border-slate-200 hover:border-blue-400 hover:bg-blue-50 rounded-lg p-5 transition-all flex items-center justify-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-microscope"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700">生產製程及檢測</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="chain-col lg:col-span-3">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-8 h-8 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center font-bold shadow-sm">3</div>
                            <h4 class="text-xl font-bold text-slate-700">下游</h4>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-6 border border-slate-200 h-full shadow-sm hover:shadow-md transition-shadow flex flex-col justify-center">
                            <div class="flex flex-col gap-4 relative z-10">
                                <div onclick="toggleCompanyList(companySectors, '筆記型電腦', 'purple')" class="cursor-pointer bg-white border border-slate-200 hover:border-purple-400 hover:bg-purple-50 rounded-lg p-5 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-laptop"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700 leading-snug">筆記型電腦</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '監視器/顯示器', 'purple')" class="cursor-pointer bg-white border border-slate-200 hover:border-purple-400 hover:bg-purple-50 rounded-lg p-5 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-desktop"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700 leading-snug">監視器／顯示器</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '電視', 'purple')" class="cursor-pointer bg-white border border-slate-200 hover:border-purple-400 hover:bg-purple-50 rounded-lg p-5 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-tv"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700">電視</h5>
                                </div>
                                <div onclick="toggleCompanyList(companySectors, '電子書', 'purple')" class="cursor-pointer bg-white border border-slate-200 hover:border-purple-400 hover:bg-purple-50 rounded-lg p-5 transition-all flex items-center gap-3 hover:-translate-y-1 shadow-sm">
                                    <div class="w-10 h-10 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center text-lg flex-shrink-0">
                                        <i class="fa-solid fa-book-open"></i>
                                    </div>
                                    <h5 class="font-bold text-slate-700">電子書</h5>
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
        banner("<?= $category ?>產業供應鏈", "從材料零組件、面板模組到終端應用，全面透視平面顯示器產業鏈夥伴");
    </script>
</body>
</html>
