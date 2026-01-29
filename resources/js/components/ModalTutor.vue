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

// ==================== TYPES ====================
interface Tutor {
    id_tutor?: number;
    nome: string;
    telefone: string;
}

// ==================== PROPS ====================
interface Props {
    open: boolean;
    tutor?: Tutor | null;
}

const props = withDefaults(defineProps<Props>(), {
    open: false,
    tutor: null,
});

// ==================== EMITS ====================
const emit = defineEmits<{
    save: [tutor: Tutor];
    close: [];
    'update:open': [value: boolean];
}>();

// ==================== STATE ====================
const formData = ref<Tutor>({
    nome: '',
    telefone: '',
});

// ==================== COMPUTED ====================
const isEditMode = computed(() => !!props.tutor);
const dialogTitle = computed(() =>
    isEditMode.value ? 'Editar Tutor' : 'Novo Tutor',
);

// ==================== HELPERS ====================
function formatPhone(value: string): string {
    if (!value) return '';
    const cleaned = value.replace(/\D/g, '');

    if (cleaned.length === 0) return '';
    if (cleaned.length <= 10) {
        return cleaned.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
    }
    return cleaned.replace(/(\d{2})(\d{5})(\d{0,4})/, '($1) $2-$3');
}

function cleanPhone(value: string): string {
    return value.replace(/\D/g, '');
}

// ==================== WATCHERS ====================
watch(
    () => props.tutor,
    (newVal) => {
        if (!newVal) {
            resetForm();
            return;
        }

        formData.value.nome = newVal.nome || '';
        formData.value.telefone = formatPhone(newVal.telefone || '');
    },
    { immediate: true },
);

watch(
    () => props.open,
    (newVal) => {
        if (!newVal) {
            resetForm();
        } else if (props.tutor) {
            nextTick(() => {
                formData.value.nome = props.tutor.nome || '';
                formData.value.telefone = formatPhone(
                    props.tutor.telefone || '',
                );
            });
        }
    },
);

// ==================== METHODS ====================
function resetForm() {
    formData.value = {
        nome: '',
        telefone: '',
    };
}

function handlePhoneInput(event: Event) {
    const input = event.target as HTMLInputElement;
    const cursorPosition = input.selectionStart || 0;
    const oldValue = formData.value.telefone;
    const newValue = formatPhone(input.value);

    formData.value.telefone = newValue;

    nextTick(() => {
        if (newValue.length >= oldValue.length) {
            input.setSelectionRange(cursorPosition + 1, cursorPosition + 1);
        } else {
            input.setSelectionRange(cursorPosition, cursorPosition);
        }
    });
}

function validateForm(): boolean {
    if (!formData.value.nome.trim()) {
        alert('Nome é obrigatório');
        return false;
    }
    if (!formData.value.telefone.trim()) {
        alert('Telefone é obrigatório');
        return false;
    }

    const cleanedPhone = cleanPhone(formData.value.telefone);
    if (cleanedPhone.length < 10) {
        alert('Telefone inválido. Digite um telefone completo.');
        return false;
    }

    return true;
}

function handleSave() {
    if (!validateForm()) return;

    const dataToSave = {
        ...formData.value,
        telefone: cleanPhone(formData.value.telefone),
    };

    emit('save', dataToSave);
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
                <div class="grid gap-2">
                    <Label for="nome">Nome *</Label>
                    <Input
                        id="nome"
                        v-model="formData.nome"
                        type="text"
                        placeholder="João da Silva"
                        required
                    />
                </div>
                <div class="grid gap-2">
                    <Label for="telefone">Telefone *</Label>
                    <Input
                        id="telefone"
                        v-model="formData.telefone"
                        @input="handlePhoneInput"
                        type="text"
                        placeholder="(11) 99999-9999"
                        maxlength="15"
                        required
                    />
                </div>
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
