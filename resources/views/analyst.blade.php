<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>Analyst </title>
    
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between p-4 py-3">
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-lg text-white">
                    &#9783;
                </div>
                <div>
                    <h1 class="text-base font-semibold leading-tight">Analyst Dashboard</h1>
                    <p class="text-sm text-slate-500">Upload your data here</p>
                </div>
            </div>
            <button class="hidden rounded-lg border border-slate-300 px-3 py-1 text-sm text-slate-600 hover:bg-slate-100" id="resetBtn">New file</button>
        </div>
    </header>
    <main class="mx-auto grid max-w-7xl gap-4 py-4 lg:grid-cols-3">
        {{-- Left: upload your data here --}}
        <section class="space-y-4 lg:col-span-1">
            <div  id="dropzone" class="cursor-pointer rounded-2xl border-2 border-dashed border-slate-300 bg-white p-6 text-center transition hover:border-indigo-600">
                <input type="file" id="fileInput" class="hidden" accept=".csv,text/csv,text/plain">
                <div class="text-3xl">&#128202;</div>
                <p class="mt-2 text-sm font-medium">Drag and drop your CSV file here or click to upload</p>
                <p class="mt-1 text-xs text-slate-400">Only CSV files are supported.Up to 10MB.Comma,semicolon, tab or space separated values are allowed.</p>
                <p id="uploadStatus" class="mt-3 text-sm hidden"></p>
            </div>

            <div id="dataset" class="hidden rounded-2xl border border-slate-200 bg-white p-4">
                <div class="flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p id="dsName" class="truncate text-sm font-semibold"></p>
                        <p id="dsMeta" class="text-xs text-slate-500"></p>
                    </div>
                </div>
                <ul class="mt-3 max-h-[26rem] space-y-2 overflow-auto pr-1 text-sm" id="dsCols"></ul>
            </div>
        </section>
        {{-- Right: chat --}}
        <section class="flex h-[calc(100vh-7.5rem)] min-h-[28rem] flex-col rounded-2xl border border-slate-200 bg-white lg:col-span-2">
            <div id="chat" class="flex-1 space-y-4 overflow-y-auto p-4">
                <div class="flex h-full flex-col items-center justify-center text-slate-400">
                    <div class="text-4xl">&#128172;</div>
                    <p class="mt-2 text-sm">Start a conversation by asking a question about your dataset.</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-2 px-4 pb-2" id="chips"></div>
            <form id="askForm" class="flex items-center gap-2 border-t border-slate-200 p-3">
                <input type="text" id="question" maxlength="500" disabled autocomplete="off" placeholder="ask me ?" class="flex-1 rounded-xl border border-slate-300 px-4 py-2 5 text-sm outline-none focus:border-indigo-500 disabled:bg-slate-100">
                <button class="rounded-xl bg-indigo-600 px-5 py-2 5 text-sm font-medium text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50">Ask</button>
            </form>

        </section>
    </main>
    
</body>
</html>