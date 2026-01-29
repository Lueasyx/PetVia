<script setup lang="ts">
import { ref, watch, computed, nextTick } from 'vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Switch } from '@/components/ui/switch';
import { Textarea } from '@/components/ui/textarea';

// ==================== TYPES ====================
interface Produto {
    id_produto?: number;
    nome: string;
    descricao: string;
    categoria: string;
    preco_venda: number;
    ativo: boolean;
}

// ==================== PROPS ====================
interface Props {
    open: boolean;
    produto?: Produto | null;
}

const props = withDefaults(defineProps<Props>(), {
    open: false,
    produto: null,
});

// ==================== EMITS ====================
const emit = defineEmits<{
    save: [produto: Produto];
    close: [];
    'update:open': [value: boolean];
}>();

// ==================== STATE ====================
const formData = ref<Produto>({
    nome: '',
    descricao: '',
    categoria: '',
    preco_venda: 0,
    ativo: true,
});

// força re-render do Select
const selectKey = ref(0);

// ==================== COMPUTED ====================
const isEditMode = computed(() => !!props.produto);

const dialogTitle = computed(() =>
    isEditMode.value ? 'Editar Produto' : 'Novo Produto',
);

const precoFormatado = computed({
    get() {
        if (!formData.value.preco_venda) return '';
        return formData.value.preco_venda.toLocaleString('pt-BR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });
    },
    set(value: string) {
        const cleanValue = value.replace(/\D/g, '');
        formData.value.preco_venda = cleanValue
            ? parseFloat(cleanValue) / 100
            : 0;
    },
});

// ==================== WATCHERS ====================
watch(
    () => props.produto,
    (newVal) => {
        if (!newVal) {
            resetForm();
            return;
        }

        formData.value.nome = newVal.nome ?? '';
        formData.value.descricao = newVal.descricao ?? '';
        formData.value.categoria = newVal.categoria ?? '';
        formData.value.preco_venda = newVal.preco_venda ?? 0;

        // 🔥 NORMALIZA BOOLEAN
        formData.value.ativo = newVal.ativo === true || newVal.ativo === 1;

        selectKey.value++;
    },
    { immediate: true },
);

watch(
    () => props.open,
    (newVal) => {
        if (!newVal) {
            resetForm();
            return;
        }

        if (props.produto) {
            nextTick(() => {
                formData.value.nome = props.produto!.nome ?? '';
                formData.value.descricao = props.produto!.descricao ?? '';
                formData.value.categoria = props.produto!.categoria ?? '';
                formData.value.preco_venda = props.produto!.preco_venda ?? 0;

                // 🔥 NORMALIZA BOOLEAN
                formData.value.ativo =
                    props.produto!.ativo === true || props.produto!.ativo === 1;

                selectKey.value++;
            });
        }
    },
);

// ==================== METHODS ====================
function resetForm() {
    formData.value = {
        nome: '',
        descricao: '',
        categoria: '',
        preco_venda: 0,
        ativo: true,
    };
    selectKey.value++;
}

function validateForm(): boolean {
    if (!formData.value.nome.trim()) {
        alert('Nome é obrigatório');
        return false;
    }
    if (!formData.value.categoria.trim()) {
        alert('Categoria é obrigatória');
        return false;
    }
    if (formData.value.preco_venda <= 0) {
        alert('Preço deve ser maior que zero');
        return false;
    }
    return true;
}

function handleSave() {
    if (!validateForm()) return;

    emit('save', {
        ...formData.value,
        ativo: Boolean(formData.value.ativo), // segurança extra
    });
}

function handleClose() {
    emit('close');
    emit('update:open', false);
}

function handleCancel() {
    resetForm();
    handleClose();
}
</script>

<template>
    <Dialog :open="open" @update:open="handleClose">
        <DialogContent class="max-w-md">
            <DialogHeader>
                <DialogTitle>{{ dialogTitle }}</DialogTitle>
            </DialogHeader>

            <div class="grid gap-4">
                <!-- Nome -->
                <div class="grid gap-2">
                    <Label for="nome">Nome *</Label>
                    <Input
                        id="nome"
                        v-model="formData.nome"
                        type="text"
                        placeholder="Royal Canin Maxi Adult"
                    />
                </div>

                <!-- Categoria -->
                <div class="grid gap-2">
                    <Label for="categoria">Categoria *</Label>
                    <Select :key="selectKey" v-model="formData.categoria">
                        <SelectTrigger id="categoria">
                            <SelectValue placeholder="Selecione a categoria" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="Cães">Cães</SelectItem>
                            <SelectItem value="Gatos">Gatos</SelectItem>
                            <SelectItem value="Higiene">Higiene</SelectItem>
                            <SelectItem value="Acessórios">
                                Acessórios
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>

                <!-- Descrição -->
                <div class="grid gap-2">
                    <Label for="descricao">Descrição</Label>
                    <Textarea
                        id="descricao"
                        v-model="formData.descricao"
                        rows="3"
                        placeholder="Descrição do produto"
                    />
                </div>

                <!-- Preço -->
                <div class="grid gap-2">
                    <Label for="preco_venda">Preço *</Label>
                    <div class="relative">
                        <span
                            class="absolute top-1/2 left-3 -translate-y-1/2 text-muted-foreground"
                        >
                            R$
                        </span>
                        <Input
                            id="preco_venda"
                            v-model="precoFormatado"
                            type="text"
                            class="pl-10"
                            placeholder="0,00"
                        />
                    </div>
                </div>

                <!-- Ativo -->
<!--                <div class="flex items-center justify-between">-->
<!--                    <Label for="ativo">Produto ativo</Label>-->
<!--                    <Switch id="ativo" v-model:checked="formData.ativo" />-->
<!--                </div>-->
            </div>

            <DialogFooter class="gap-2">
                <Button variant="secondary" @click="handleCancel">
                    Cancelar
                </Button>
                <Button @click="handleSave">
                    {{ isEditMode ? 'Salvar' : 'Criar' }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
