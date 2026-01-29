<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import PetController from '@/actions/App/Http/Controllers/PetController';
import TutorController from '@/actions/App/Http/Controllers/TutorController';
import ProdutoController from '@/actions/App/Http/Controllers/ProdutoController';
import DataGrid from '@/components/DataGrid.vue';
import ModalPet from '@/components/ModalPet.vue';
import ModalProdutos from '@/components/ModalProdutos.vue';
import ModalTutor from '@/components/ModalTutor.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import AppLayout from '@/layouts/AppLayout.vue';
import { cadastroIndex } from '@/routes';
import type { BreadcrumbItem } from '@/types';
import type { Column } from '@/types/datagrid';
import Produto from '@/routes/produto';

// ==================== PROPS ====================
const props = defineProps<{
    tutores: {
        data: any[];
        current_page: number;
        per_page: number;
        total: number;
        last_page: number;
        from: number | null;
        to: number | null;
    };
    todosTutores: any[];
    pets: {
        data: any[];
        current_page: number;
        per_page: number;
        total: number;
        last_page: number;
        from: number | null;
        to: number | null;
    };
    produtos: {
        data: any[];
        current_page: number;
        per_page: number;
        total: number;
        last_page: number;
        from: number | null;
        to: number | null;
    };
    activeTab?: string;
}>();

// ==================== ESTADO ====================
const activeTab = ref(props.activeTab || 'Tutores');
const isModalTutorOpen = ref(false);
const isModalPetOpen = ref(false);
const isModalProdutoOpen = ref(false);
const selectedTutor = ref<any>(null);
const selectedPet = ref<any>(null);
const selectedProduto = ref<any>(null);

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Cadastro',
        href: cadastroIndex().url,
    },
];

// ==================== COLUNAS ====================
const tutorColumns: Column[] = [
    // { key: 'id_tutor', label: 'ID', sortable: true, width: '80px' },
    { key: 'nome', label: 'Nome', sortable: true },
    { key: 'telefone', label: 'Telefone', sortable: true },
];

const petColumns: Column[] = [
    // { key: 'id_pet', label: 'ID', sortable: true, width: '80px' },
    { key: 'nome', label: 'Nome', sortable: true },
    { key: 'especie', label: 'Espécie', sortable: true },
    { key: 'raca', label: 'Raça', sortable: true },
    { key: 'sexo', label: 'Sexo', sortable: true },
    { key: 'data_nascimento', label: 'Data de nascimento', sortable: true },
    { key: 'nome_tutor', label: 'Tutor', sortable: true },
];

const produtoColumns: Column[] = [
    // { key: 'id_produto', label: 'ID', sortable: true, width: '80px' },
    { key: 'nome', label: 'Nome', sortable: true },
    { key: 'categoria', label: 'Categoria', sortable: true },
    { key: 'descricao', label: 'Descrição', sortable: true },
    { key: 'preco_formatado', label: 'Preço', sortable: true, align: 'right' },
    // { key: 'estoque', label: 'Em Estoque', sortable: true, align: 'center' },
];

// ==================== HELPERS ====================
function formatarPreco(preco: number): string {
    try {
        return new Intl.NumberFormat('pt-BR', {
            style: 'currency',
            currency: 'BRL',
        }).format(preco);
    } catch {
        return 'R$ 0,00';
    }
}

function formatarData(data: string | null | undefined): string {
    if (!data) return '-';

    try {
        const dataLimpa = data.split('T')[0];
        const [ano, mes, dia] = dataLimpa.split('-');
        return `${dia}/${mes}/${ano}`;
    } catch {
        return '-';
    }
}

function stringToBoolean(value: any): boolean {
    if (typeof value === 'boolean') return value;
    if (typeof value === 'string') {
        return value.toLowerCase() === 'sim' || value === '1';
    }
    return !!value;
}

// ==================== COMPUTED ====================
const tutorGridData = computed(() => {
    return props.tutores.data.map((item: any) => ({
        id_tutor: item.id,
        nome: item.nome,
        telefone: item.telefone,
        _original: {
            id_tutor: item.id,
            nome: item.nome,
            telefone: item.telefone,
        },
    }));
});

const petGridData = computed(() => {
    const data = props.pets.data.map((item: any) => {

        return {
            id_pet: item.id_pet,
            nome: item.nome || 'N/A',
            especie: item.especie || 'N/A',
            raca: item.raca || 'N/A',
            sexo: item.sexo || 'N/A',
            data_nascimento: formatarData(item.data_nascimento),
            nome_tutor: item.nome_tutor || 'N/A',
            _original: {
                id_pet: item.id_pet,
                nome: item.nome,
                especie: item.especie,
                raca: item.raca,
                sexo: item.sexo,
                data_nascimento: item.data_nascimento
                    ? item.data_nascimento.split('T')[0]
                    : '',
                id_tutor: item.tutor_id,
            },
        };
    });
    return data;
});

const produtoGridData = computed(() => {
    return props.produtos.data.map((item: any) => ({
        id_produto: item.id_produto,
        nome: item.nome || 'N/A',
        categoria: item.categoria || 'N/A',
        descricao: item.descricao || 'N/A',
        preco_formatado: formatarPreco(parseFloat(item.preco_venda) || 0),
        estoque: stringToBoolean(item.ativo),
        _original: {
            id_produto: item.id_produto,
            nome: item.nome,
            categoria: item.categoria,
            descricao: item.descricao,
            preco_venda: parseFloat(item.preco_venda) || 0,
            ativo: stringToBoolean(item.ativo),
        },
    }));
});

// ==================== TUTOR HANDLERS ✅ ====================
function handleEditTutor(row: any) {
    selectedTutor.value = row._original;
    isModalTutorOpen.value = true;
}

function handleDeleteTutor(row: any) {
    if (!confirm(`⚠️ Deseja realmente excluir o tutor ${row.nome}?`)) return;

    router.delete(TutorController.destroy.url(row.id_tutor), {
        preserveScroll: true,
        onSuccess: () => {
            alert(`✅ Tutor (${row.nome}) deletado com sucesso!`);
        },
        onError: () => {
            alert('❌ Erro ao deletar tutor');
        },
    });
}

function handleAddTutor() {
    selectedTutor.value = null;
    isModalTutorOpen.value = true;
}

function handleModalSaveTutor(dados: any) {

    if (selectedTutor.value) {
        const rowId = selectedTutor.value.id_tutor;
        router.put(
            TutorController.update.url(rowId),
            { data: { dados } },
            {
                preserveScroll: true,
                onSuccess: () => {
                    isModalTutorOpen.value = false;
                    selectedTutor.value = null;
                    alert('✅ Tutor atualizado com sucesso!');
                },
                onError: (errors) => {
                    alert('❌ Erro ao atualizar tutor');
                    console.error('❌ Erros:', errors);
                },
            },
        );
    } else {
        router.post(
            TutorController.store.url(),
            { data: { dados } },
            {
                preserveScroll: true,
                onSuccess: () => {
                    isModalTutorOpen.value = false;
                    alert('✅ Tutor adicionado com sucesso!');
                },
                onError: (errors) => {
                    alert('❌ Erro ao adicionar tutor');
                    console.error('❌ Erros:', errors);
                },
            },
        );
    }
}

// ==================== PET HANDLERS ====================
function handleEditPet(row: any) {
    selectedPet.value = row._original;
    isModalPetOpen.value = true;
}

function handleDeletePet(row: any) {
    if (!confirm(`Deseja realmente excluir o pet ${row.nome}?`)) return;

    router.delete(PetController.destroy.url(row.id_pet), {
        preserveScroll: true,
        onSuccess: () => {
            alert('✅ Pet deletado com sucesso!');
        },
        onError: (errors) => {
            alert('❌ Erro ao deletar pet');
            console.error('Erros:', errors);
        },
    });
}

function handleAddPet() {
    selectedPet.value = null;
    isModalPetOpen.value = true;
}

function handleModalSavePet(dados: any) {

    if (selectedPet.value) {
        const rowId = selectedPet.value.id_pet;
        router.put(
            PetController.update.url(rowId),
            { data: { dados } },
            {
                preserveScroll: true,
                onSuccess: () => {
                    isModalPetOpen.value = false;
                    selectedPet.value = null;
                    alert('✅ Pet atualizado com sucesso!');
                },
                onError: (errors) => {
                    alert('❌ Erro ao atualizar pet');
                    console.error('Erros:', errors);
                },
            },
        );
    } else {
        router.post(
            PetController.store.url(),
            { data: { dados } },
            {
                preserveScroll: true,
                onSuccess: () => {
                    isModalPetOpen.value = false;
                    alert('✅ Pet criado com sucesso!');
                },
                onError: (errors) => {
                    alert('❌ Erro ao criar pet');
                    console.error('Erros:', errors);
                },
            },
        );
    }
}

// ==================== PRODUTO HANDLERS ====================
function handleEditProduto(row: any) {
    selectedProduto.value = row._original;
    isModalProdutoOpen.value = true;
}

function handleDeleteProduto(row: any) {
    if (!confirm(`Deseja realmente excluir o produto ${row.nome}?`)) return;

    router.delete(ProdutoController.destroy.url(row.id_produto), {
        preserveScroll: true,
        onSuccess: () => {
            alert('✅ Produto deletado com sucesso!');
        },
        onError: (errors) => {
            alert('❌ Erro ao deletar produto');
            console.error('Erros:', errors);
        },
    });
}

function handleAddProduto() {
    selectedProduto.value = null;
    isModalProdutoOpen.value = true;
}

function handleModalSaveProduto(dados: any) {

    if (selectedProduto.value) {
        const rowId = selectedProduto.value.id_produto;
        router.put(
            ProdutoController.update.url(rowId),
            { data: { dados } },
            {
                preserveScroll: true,
                onSuccess: () => {
                    isModalProdutoOpen.value = false;
                    selectedProduto.value = null;
                    alert('✅ Produto atualizado com sucesso!');
                },
                onError: (errors) => {
                    alert('❌ Erro ao atualizar produto');
                    console.error('Erros:', errors);
                },
            },
        );
    } else {
        router.post(
            ProdutoController.store.url(),
            { data: { dados } },
            {
                preserveScroll: true,
                onSuccess: () => {
                    isModalProdutoOpen.value = false;
                    alert('✅ Produto criado com sucesso!');
                },
                onError: (errors) => {
                    alert('❌ Erro ao criar produto');
                    console.error('Erros:', errors);
                },
            },
        );
    }
}

// ==================== PAGINAÇÃO ====================
function goToPageTutor(page: number) {
    router.get(
        cadastroIndex().url,
        {
            page_tutor: page,
            page_pet: props.pets.current_page,
            page_produto: props.produtos.current_page,
            tab: 'Tutores',
        },
        {
            preserveScroll: true,
            preserveState: true,
            only: ['tutores'],
        },
    );
}

function goToPagePet(page: number) {
    router.get(
        cadastroIndex().url,
        {
            page_tutor: props.tutores.current_page,
            page_pet: page,
            page_produto: props.produtos.current_page,
            tab: 'Pets',
        },
        {
            preserveScroll: true,
            preserveState: true,
            only: ['pets'],
        },
    );
}

function goToPageProduto(page: number) {
    router.get(
        cadastroIndex().url,
        {
            page_tutor: props.tutores.current_page,
            page_pet: props.pets.current_page,
            page_produto: page,
            tab: 'Produtos',
        },
        {
            preserveScroll: true,
            preserveState: true,
            only: ['produtos'],
        },
    );
}
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full w-full flex-col gap-6 p-4">
            <Tabs v-model="activeTab" default-value="Tutores">
                <TabsList>
                    <TabsTrigger value="Tutores">Tutores</TabsTrigger>
                    <TabsTrigger value="Pets">Pets</TabsTrigger>
                    <TabsTrigger value="Produtos">Produtos</TabsTrigger>
                </TabsList>

                <!-- ==================== TAB TUTORES ==================== -->
                <TabsContent value="Tutores">
                    <Card>
                        <CardHeader>
                            <CardTitle>Tutores</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <DataGrid
                                :columns="tutorColumns"
                                :data="tutorGridData"
                                :pagination="tutores"
                                :on-page-change="goToPageTutor"
                                :on-edit="handleEditTutor"
                                :on-delete="handleDeleteTutor"
                                :on-add="handleAddTutor"
                            />
                        </CardContent>
                    </Card>
                </TabsContent>

                <!-- ==================== TAB PETS ==================== -->
                <TabsContent value="Pets">
                    <Card>
                        <CardHeader>
                            <CardTitle>Pets</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <DataGrid
                                :columns="petColumns"
                                :data="petGridData"
                                :pagination="pets"
                                :on-page-change="goToPagePet"
                                :on-edit="handleEditPet"
                                :on-delete="handleDeletePet"
                                :on-add="handleAddPet"
                            />
                        </CardContent>
                    </Card>
                </TabsContent>

                <!-- ==================== TAB PRODUTOS ==================== -->
                <TabsContent value="Produtos">
                    <Card>
                        <CardHeader>
                            <CardTitle>Produtos</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <DataGrid
                                :columns="produtoColumns"
                                :data="produtoGridData"
                                :pagination="produtos"
                                :on-page-change="goToPageProduto"
                                :on-edit="handleEditProduto"
                                :on-delete="handleDeleteProduto"
                                :on-add="handleAddProduto"
                            />
                        </CardContent>
                    </Card>
                </TabsContent>
            </Tabs>
        </div>

        <!-- ==================== MODAIS ==================== -->
        <!-- Modal Tutor -->
        <ModalTutor
            :open="isModalTutorOpen"
            :tutor="selectedTutor"
            @save="handleModalSaveTutor"
            @close="isModalTutorOpen = false"
            @update:open="(value) => (isModalTutorOpen = value)"
        />

        <!-- Modal Pet -->
        <ModalPet
            :open="isModalPetOpen"
            :pet="selectedPet"
            :tutores="todosTutores"
            @save="handleModalSavePet"
            @close="isModalPetOpen = false"
            @update:open="(value) => (isModalPetOpen = value)"
        />

        <!-- Modal Produto -->
        <ModalProdutos
            :open="isModalProdutoOpen"
            :produto="selectedProduto"
            @save="handleModalSaveProduto"
            @close="isModalProdutoOpen = false"
            @update:open="(value) => (isModalProdutoOpen = value)"
        />
    </AppLayout>
</template>
