<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>資訊報價單管理</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex h-screen bg-gray-100">
  <!-- 側邊欄 START -->
  <aside class="w-64 bg-white border-r">
    <!-- Logo 或系統名稱 -->
    <div class="p-4 text-xl font-bold border-b">
      資訊報價管理系統
    </div>
    <!-- 導覽選單 -->
    <nav class="mt-4">
      <a href="#" class="block px-4 py-2 hover:bg-gray-200">🏠 首頁</a>
      <a href="#" class="block px-4 py-2 hover:bg-gray-200">📋 報價列表</a>
      <a href="#" class="block px-4 py-2 hover:bg-gray-200">➕ 新增報價</a>
      <!-- 可依需求再新增項目 -->
    </nav>
  </aside>
  <!-- 側邊欄 END -->

  <!-- 主欄位 START -->
  <main class="flex-1 p-6 overflow-y-auto">
    <!-- 頁面標題 -->
    <h1 class="text-2xl font-semibold mb-6">儀表板</h1>

    <!-- 這裡開始放主要內容：圖表、統計、快速連結等 -->
    <div class="grid grid-cols-2 gap-6">
      <!-- 範例卡片 1 -->
      <div class="p-4 bg-white rounded-2xl shadow">
        <h2 class="text-lg font-medium mb-2">總報價單數</h2>
        <p class="text-3xl">128</p>
      </div>
      <!-- 範例卡片 2 -->
      <div class="p-4 bg-white rounded-2xl shadow">
        <h2 class="text-lg font-medium mb-2">本月業績</h2>
        <p class="text-3xl">NT$ 45,600</p>
      </div>
      <!-- 可再新增更多卡片 -->
    </div>
  </main>
  <!-- 主欄位 END -->
</body>
</html>