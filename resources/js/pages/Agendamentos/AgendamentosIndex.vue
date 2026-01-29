<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AgendamentoController from '@/actions/App/Http/Controllers/AgendamentoController';
import DataGrid from '@/components/DataGrid.vue';
import ModalAgendamento from '@/components/ModalAgendamento.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { agendamentoIndex } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { toast } from 'vue-sonner';
import type { Column } from '@/types/datagrid';

// ==================== PROPS ====================
const props = defineProps<{
    agendamentos: {
        data: any[];
        current_page: number;
        per_page: number;
        total: number;
        last_page: number;
        from: number | null;
        to: number | null;
    };
    tutores: any[];
    pets: any[];
    servicos: any[];
}>();

// ==================== ESTADO ====================
const isModalOpen = ref(false);
const selectedAgendamento = ref<any>(null);

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Agendamento',
        href: agendamentoIndex(),
    },
];

// ==================== COLUNAS ====================
const columns: Column[] = [
    // {
    //     key: 'id',
    //     label: 'ID',
    //     sortable: true,
    //     width: '80px',
    // },
    {
        key: 'tutor_nome',
        label: 'Tutor',
        sortable: true,
    },
    {
        key: 'pet_nome',
        label: 'Pet',
        sortable: true,
    },
    {
        key: 'servico_nome',
        label: 'Serviço',
        sortable: true,
    },
    {
        key: 'data_formatada',
        label: 'Data',
        sortable: true,
    },
    {
        key: 'hora_formatada',
        label: 'Horário',
        sortable: true,
        align: 'center',
    },
];

// ==================== COMPUTED ====================
const gridData = computed(() => {
    return props.agendamentos.data.map((item: any) => ({
        id: item.id,
        tutor_nome: item.tutor?.nome || 'N/A',
        tutor_id: item.tutor?.id_tutor || item.tutor?.id,
        pet_nome: item.pet?.nome || 'N/A',
        pet_id: item.pet?.id_pet || item.pet?.id,
        servico_nome: item.servico?.nome || 'N/A',
        servico_id: item.servico?.id_servico || item.servico?.id,
        data_formatada: formatarData(item.data),
        hora_formatada: formatarHora(item.hora),
        _original: item,
    }));
});

// ==================== HELPERS ====================
function formatarData(data: string): string {
    try {
        const date = new Date(data);
        return date.toLocaleDateString('pt-BR');
    } catch (err) {
        return 'erro: ' + err + data;
    }
}

function formatarHora(hora: string): string {
    try {
        return hora.substring(0, 5);
    } catch (err) {
        return 'erro: ' + err + hora;
    }
}

// ==================== HANDLERS ====================
function handleEdit(row: any, column?: string, value?: any) {
    if (!column) {
        selectedAgendamento.value = row._original;
        isModalOpen.value = true;
        return;
    }
}

function handleDelete(row: any) {
    if (confirm('Deseja realmente excluir este agendamento?')) {
        router.delete(AgendamentoController.destroy.url(row.id), {
            preserveScroll: true,
            onSuccess: () => {
                alert('✅ Agendamento deletado com sucesso!');
            },
            onError: () => {
                alert('❌ Erro ao deletar agendamento');
            },
        });
    }
}

function handleAdd() {
    selectedAgendamento.value = null;
    isModalOpen.value = true;
}

function handleModalSave(dados: any) {
    if (selectedAgendamento.value) {
        const rowId = selectedAgendamento.value.id;
        router.put(
            AgendamentoController.update.url(rowId),
            { data: { dados } },
            {
                preserveScroll: true,
                onSuccess: () => {
                    isModalOpen.value = false;
                    selectedAgendamento.value = null;
                    alert('✅ Agendamento editado com sucesso!');
                },
                onError: (errors) => {
                    alert('❌ Erro ao editar agendamento');
                    console.error('Erros:', errors);
                },
            },
        );
    } else {
        router.post(
            AgendamentoController.store.url(),
            { data: { dados } },
            {
                preserveScroll: true,
                onSuccess: () => {
                    isModalOpen.value = false;
                    alert('✅ Agendamento criado com sucesso!');
                },
                onError: (errors) => {
                    alert('❌ Erro ao criar agendamento');
                    console.error('Erros:', errors);
                },
            },
        );
    }
}

// ==================== PAGINAÇÃO ====================
function goToPage(page: number) {
    router.get(
        agendamentoIndex().url,
        { page },
        {
            preserveScroll: true,
            preserveState: true,
            only: ['agendamentos'],
        },
    );
}
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold">Agendamentos</h1>
                <div class="text-sm text-gray-600">
                    Total: {{ agendamentos.total }} agendamentos
                </div>
            </div>

            <div class="flex-1 overflow-auto">
                <DataGrid
                    :columns="columns"
                    :data="gridData"
                    :pagination="agendamentos"
                    :on-page-change="goToPage"
                    :on-edit="handleEdit"
                    :on-delete="handleDelete"
                    :on-add="handleAdd"
                />
            </div>
        </div>

        <ModalAgendamento
            :open="isModalOpen"
            :agendamento="selectedAgendamento"
            :tutores="tutores"
            :pets="pets"
            :servicos="servicos"
            @save="handleModalSave"
            @close="isModalOpen = false"
            @update:open="(value) => (isModalOpen = value)"
        />
    </AppLayout>
</template>
