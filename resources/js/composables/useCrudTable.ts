import { router } from '@inertiajs/vue3';
import { computed, reactive, ref, watch } from 'vue';

export type ConfirmActionType =
    | 'delete'
    | 'restore'
    | 'destroy'
    | 'bulk-delete'
    | 'bulk-destroy';

export function useCrudTable<T extends { id: string; row_no: number }>(
    baseUrl: string,
    getItems: () => T[],
    initialFilters: {
        search?: string;
        trashed?: string;
        sort?: string;
        dir?: string;
    },
) {
    const search = ref(initialFilters.search ?? '');
    const trashed = ref(initialFilters.trashed ?? 'without');
    const sort = ref(initialFilters.sort ?? '');
    const dir = ref<'asc' | 'desc'>(
        initialFilters.dir === 'desc' ? 'desc' : 'asc',
    );
    const selectedIds = ref<string[]>([]);
    const rowOrders = reactive<Record<string, number>>({});
    const reorderProcessing = ref(false);

    const confirmState = reactive<{
        open: boolean;
        action: ConfirmActionType;
        targetId: string | null;
        processing: boolean;
    }>({
        open: false,
        action: 'delete',
        targetId: null,
        processing: false,
    });

    function syncRowOrders() {
        for (const key of Object.keys(rowOrders)) {
            delete rowOrders[key];
        }
        for (const item of getItems()) {
            rowOrders[item.id] = item.row_no;
        }
    }

    syncRowOrders();
    watch(getItems, () => {
        syncRowOrders();
        selectedIds.value = [];
    });

    const hasOrderChanges = computed(() =>
        getItems().some((item) => Number(rowOrders[item.id]) !== item.row_no),
    );

    const allSelected = computed(() => {
        const items = getItems();
        return (
            items.length > 0 &&
            items.every((item) => selectedIds.value.includes(item.id))
        );
    });

    function toggleAll() {
        if (allSelected.value) {
            selectedIds.value = [];
        } else {
            selectedIds.value = getItems().map((item) => item.id);
        }
    }

    function toggleSelect(id: string) {
        if (selectedIds.value.includes(id)) {
            selectedIds.value = selectedIds.value.filter((item) => item !== id);
        } else {
            selectedIds.value = [...selectedIds.value, id];
        }
    }

    function applyFilter() {
        router.get(
            baseUrl,
            {
                search: search.value || undefined,
                trashed:
                    trashed.value !== 'without' ? trashed.value : undefined,
                sort: sort.value || undefined,
                dir: sort.value ? dir.value : undefined,
            },
            { preserveState: true, replace: true },
        );
    }

    function toggleSort(column: string) {
        if (sort.value === column) {
            dir.value = dir.value === 'asc' ? 'desc' : 'asc';
        } else {
            sort.value = column;
            dir.value = 'asc';
        }
        applyFilter();
    }

    function setTrashed(mode: string) {
        trashed.value = mode;
        applyFilter();
    }

    function bumpOrder(id: string, delta: number) {
        const current = Number(rowOrders[id] ?? 0);
        rowOrders[id] = Math.max(0, current + delta);
    }

    function saveOrder() {
        const items = getItems().map((item) => ({
            id: item.id,
            row_no: Math.max(
                0,
                Number.parseInt(String(rowOrders[item.id] ?? 0), 10) || 0,
            ),
        }));

        if (items.length === 0) {
            return;
        }

        reorderProcessing.value = true;
        router.post(
            `${baseUrl}/reorder`,
            { items },
            {
                preserveScroll: true,
                onFinish: () => {
                    reorderProcessing.value = false;
                },
            },
        );
    }

    function openConfirm(
        action: ConfirmActionType,
        targetId: string | null = null,
    ) {
        confirmState.action = action;
        confirmState.targetId = targetId;
        confirmState.open = true;
    }

    function executeConfirm() {
        confirmState.processing = true;
        const finish = () => {
            confirmState.processing = false;
            confirmState.open = false;
            confirmState.targetId = null;
            selectedIds.value = [];
        };

        if (confirmState.action === 'delete' && confirmState.targetId) {
            router.delete(`${baseUrl}/${confirmState.targetId}`, {
                preserveScroll: true,
                onFinish: finish,
            });
            return;
        }
        if (confirmState.action === 'restore' && confirmState.targetId) {
            router.post(
                `${baseUrl}/${confirmState.targetId}/restore`,
                {},
                { preserveScroll: true, onFinish: finish },
            );
            return;
        }
        if (confirmState.action === 'destroy' && confirmState.targetId) {
            router.delete(`${baseUrl}/${confirmState.targetId}/destroy`, {
                preserveScroll: true,
                onFinish: finish,
            });
            return;
        }
        if (confirmState.action === 'bulk-delete') {
            router.post(
                `${baseUrl}/bulk-delete`,
                { ids: selectedIds.value },
                { preserveScroll: true, onFinish: finish },
            );
            return;
        }
        if (confirmState.action === 'bulk-destroy') {
            router.post(
                `${baseUrl}/bulk-destroy`,
                { ids: selectedIds.value },
                { preserveScroll: true, onFinish: finish },
            );
        }
    }

    return {
        search,
        trashed,
        sort,
        dir,
        selectedIds,
        rowOrders,
        reorderProcessing,
        hasOrderChanges,
        allSelected,
        confirmState,
        toggleAll,
        toggleSelect,
        applyFilter,
        toggleSort,
        setTrashed,
        bumpOrder,
        saveOrder,
        openConfirm,
        executeConfirm,
    };
}
