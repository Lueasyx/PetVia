<script setup lang="ts">
import { Check, ChevronsUpDown } from 'lucide-vue-next';
import { ref, watch, computed, nextTick } from 'vue';
import { Button } from '@/components/ui/button';
import {
    Command,
    CommandEmpty,
    CommandGroup,
    CommandInput,
    CommandItem,
    CommandList,
} from '@/components/ui/command';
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
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { cn } from '@/lib/utils';

// ==================== TYPES ====================
interface Tutor {
    id: number;
    nome: string;
    telefone?: string;
}

interface Pet {
    id_pet?: number;
    nome: string;
    especie: string;
    raca: string;
    sexo: 'M' | 'F';
    data_nascimento: string;
    id_tutor: number | null;
}

// ==================== PROPS ====================
interface Props {
    open: boolean;
    pet?: Pet | null;
    tutores: Tutor[];
}

const props = withDefaults(defineProps<Props>(), {
    open: false,
    pet: null,
    tutores: () => [],
});

// ==================== EMITS ====================
const emit = defineEmits<{
    save: [pet: Pet];
    close: [];
    'update:open': [value: boolean];
}>();

// ==================== STATE ====================
const tutorOpen = ref(false);
const formData = ref<Pet>({
    id_pet: undefined,
    nome: '',
    especie: '',
    raca: '',
    sexo: 'M',
    data_nascimento: '',
    id_tutor: null,
});

// ==================== HELPERS ====================
function normalizeSexo(value: any): 'M' | 'F' {
    if (!value) return 'M';
    const str = String(value).toUpperCase();

    if (str === 'M' || str === 'MACHO' || str === 'MALE' || str === 'MASCULINO')
        return 'M';

    if (
        str === 'F' ||
        str === 'FÊMEA' ||
        str === 'FEMEA' ||
        str === 'FEMALE' ||
        str === 'FEMININO'
    )
        return 'F';

    return 'M';
}

// ==================== COMPUTED ====================
const isEditMode = computed(() => !!props.pet?.id_pet);
const dialogTitle = computed(() =>
    isEditMode.value ? 'Editar Pet' : 'Novo Pet',
);

const selectedTutor = computed(() => {
    if (!formData.value.id_tutor) return undefined;

    return props.tutores.find((t) => t.id === formData.value.id_tutor);
});

// ==================== WATCHERS ====================
watch(
    () => props.pet,
    (newVal) => {
        if (!newVal) {
            resetForm();
            return;
        }

        formData.value.id_pet = newVal.id_pet;
        formData.value.nome = newVal.nome || '';
        formData.value.especie = newVal.especie || '';
        formData.value.raca = newVal.raca || '';
        formData.value.sexo = normalizeSexo(newVal.sexo);
        formData.value.data_nascimento = newVal.data_nascimento || '';
        formData.value.id_tutor = newVal.id_tutor || null;
    },
    { immediate: true },
);

watch(
    () => props.open,
    (newVal) => {
        if (!newVal) {
            resetForm();
        } else if (props.pet) {
            nextTick(() => {
                formData.value.id_pet = props.pet.id_pet;
                formData.value.nome = props.pet.nome;
                formData.value.especie = props.pet.especie;
                formData.value.raca = props.pet.raca;
                formData.value.sexo = normalizeSexo(props.pet.sexo);
                formData.value.data_nascimento = props.pet.data_nascimento;
                formData.value.id_tutor = props.pet.id_tutor;
            });
        }
    },
);

// ==================== METHODS ====================
function resetForm() {
    formData.value = {
        id_pet: undefined,
        nome: '',
        especie: '',
        raca: '',
        sexo: 'M',
        data_nascimento: '',
        id_tutor: null,
    };
}

function validateForm(): boolean {
    if (!formData.value.nome.trim()) {
        alert('Nome é obrigatório');
        return false;
    }
    if (!formData.value.especie.trim()) {
        alert('Espécie é obrigatória');
        return false;
    }
    if (!formData.value.id_tutor) {
        alert('Tutor é obrigatório');
        return false;
    }
    return true;
}

function handleSave() {
    if (!validateForm()) return;
    emit('save', { ...formData.value });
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
                        placeholder="Rex"
                        required
                    />
                </div>

                <!-- Tutor -->
                <div class="grid gap-3">
                    <Label for="tutor-combobox">Tutor *</Label>
                    <Popover v-model:open="tutorOpen">
                        <PopoverTrigger as-child>
                            <Button
                                id="tutor-combobox"
                                variant="outline"
                                role="combobox"
                                :aria-expanded="tutorOpen"
                                class="justify-between font-normal"
                            >
                                {{
                                    selectedTutor
                                        ? selectedTutor.nome
                                        : 'Selecione o tutor...'
                                }}
                                <ChevronsUpDown
                                    class="ml-2 h-4 w-4 shrink-0 opacity-50"
                                />
                            </Button>
                        </PopoverTrigger>
                        <PopoverContent class="w-[400px] p-0">
                            <Command>
                                <CommandInput placeholder="Buscar tutor..." />
                                <CommandList>
                                    <CommandEmpty>
                                        Nenhum tutor encontrado.
                                    </CommandEmpty>
                                    <CommandGroup>
                                        <CommandItem
                                            v-for="tutor in tutores"
                                            :key="tutor.id"
                                            :value="tutor.nome"
                                            @select="
                                                () => {
                                                    formData.id_tutor =
                                                        tutor.id;
                                                    tutorOpen = false;
                                                }
                                            "
                                        >
                                            <Check
                                                :class="
                                                    cn(
                                                        'mr-2 h-4 w-4',
                                                        formData.id_tutor ===
                                                            tutor.id
                                                            ? 'opacity-100'
                                                            : 'opacity-0',
                                                    )
                                                "
                                            />
                                            {{ tutor.nome }}
                                        </CommandItem>
                                    </CommandGroup>
                                </CommandList>
                            </Command>
                        </PopoverContent>
                    </Popover>
                </div>

                <!-- Espécie e Raça -->
                <div class="grid grid-cols-2 gap-3">
                    <div class="grid gap-2">
                        <Label for="especie">Espécie *</Label>
                        <Input
                            id="especie"
                            v-model="formData.especie"
                            type="text"
                            placeholder="Cachorro"
                            required
                        />
                    </div>
                    <div class="grid gap-2">
                        <Label for="raca">Raça</Label>
                        <Input
                            id="raca"
                            v-model="formData.raca"
                            type="text"
                            placeholder="Labrador"
                        />
                    </div>
                </div>

                <!-- Sexo e Data de Nascimento -->
                <div class="grid grid-cols-2 gap-3">
                    <div class="grid gap-2">
                        <Label for="sexo">Sexo</Label>
                        <Select v-model="formData.sexo">
                            <SelectTrigger id="sexo">
                                <SelectValue placeholder="Selecione" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="M">Macho</SelectItem>
                                <SelectItem value="F">Fêmea</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                    <div class="grid gap-2">
                        <Label for="data_nascimento">Nascimento</Label>
                        <Input
                            id="data_nascimento"
                            v-model="formData.data_nascimento"
                            type="date"
                        />
                    </div>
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
