<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4">
        <div class="grid gap-4 md:grid-cols-2">
            <!-- 健康記録フォーム -->
            <div>
                <h2 class="mb-4 text-xl font-semibold">今日の記録</h2>
                <livewire:health-record-form />
            </div>

            <!-- グラフ表示エリア -->
            <div class="rounded-lg border border-neutral-200 p-4 dark:border-neutral-700">
                <livewire:health-record-chart />
            </div>
        </div>

        <!-- 記録一覧 -->
        <div class="flex-1 rounded-lg border border-neutral-200 p-4 dark:border-neutral-700">
            <h2 class="mb-4 text-xl font-semibold">記録一覧</h2>
            <livewire:health-record-list />
        </div>
    </div>
</x-layouts.app>
