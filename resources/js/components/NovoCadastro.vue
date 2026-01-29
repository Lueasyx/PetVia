<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import type { DateValue } from '@internationalized/date';
import {
    DateFormatter,
    getLocalTimeZone,
    today,
} from '@internationalized/date';
import { ChevronDownIcon } from 'lucide-vue-next';
import type { Ref } from 'vue';
import { ref, useTemplateRef } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import { Button } from '@/components/ui/button';
import { Calendar } from '@/components/ui/calendar';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { cn } from '@/lib/utils';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover';
const defaultPlaceholder = today(getLocalTimeZone());
const date = ref() as Ref<DateValue>;
const df = new DateFormatter('en-US', {
    dateStyle: 'long',
});
const open = ref(false);
</script>

<template>
    <div class="space-y-6">
        <div class="space-y-4 rounded-lg">
            <Dialog>
                <DialogTrigger as-child>
                    <Button data-test="delete-user-button">
                        Novo agendamento
                    </Button>
                </DialogTrigger>
                <DialogContent>
                    <Form
                        v-bind="ProfileController.destroy.form()"
                        reset-on-success
                        @error="() => passwordInput?.$el?.focus()"
                        :options="{
                            preserveScroll: true,
                        }"
                        class="space-y-6"
                        v-slot="{ errors, processing, reset, clearErrors }"
                    >
                        <DialogHeader class="space-y-3">
                            <DialogTitle
                                >Marcar um novo agendamento</DialogTitle
                            >
                        </DialogHeader>

                        <div class="grid gap-4">
                            <div class="grid gap-3">
                                <Label for="name-tutor">Tutor</Label>
                                <Input id="name-tutor" name="name" />
                            </div>
                            <div class="grid gap-3">
                                <Label for="name-pet">Nome do pet</Label>
                                <Input id="name-pet" name="Pet" />
                            </div>
                            <div class="flex gap-3">
                                <div class="flex w-1/2 flex-col gap-3">
                                    <Label for="date-picker" class="px-1">
                                        Date
                                    </Label>
                                    <Popover v-model:open="open">
                                        <PopoverTrigger as-child>
                                            <Button
                                                id="date-picker"
                                                variant="outline"
                                                class="justify-between font-normal"
                                            >
                                                {{
                                                    date
                                                        ? date
                                                              .toDate(
                                                                  getLocalTimeZone(),
                                                              )
                                                              .toLocaleDateString()
                                                        : 'Escolha uma data'
                                                }}
                                                <ChevronDownIcon />
                                            </Button>
                                        </PopoverTrigger>
                                        <PopoverContent
                                            class="w-auto overflow-hidden p-0"
                                            align="start"
                                        >
                                            <Calendar
                                                :model-value="date"
                                                @update:model-value="
                                                    (value) => {
                                                        if (value) {
                                                            date = value;
                                                            open = false;
                                                        }
                                                    }
                                                "
                                            />
                                        </PopoverContent>
                                    </Popover>
                                </div>
                                <div class="flex w-1/2 flex-col gap-3">
                                    <Label for="time-picker" class="px-1">
                                        Time
                                    </Label>
                                    <Input
                                        id="time-picker"
                                        type="time"
                                        step="1"
                                        default-value="10:30:00"
                                        class="appearance-none bg-background [&::-webkit-calendar-picker-indicator]:hidden [&::-webkit-calendar-picker-indicator]:appearance-none"
                                    />
                                </div>
                            </div>
                        </div>

                        <DialogFooter class="gap-2">
                            <DialogClose as-child>
                                <Button
                                    variant="secondary"
                                    @click="
                                        () => {
                                            clearErrors();
                                            reset();
                                        }
                                    "
                                >
                                    Cancel
                                </Button>
                            </DialogClose>

                            <Button
                                type="submit"
                                variant="destructive"
                                :disabled="processing"
                                data-test="confirm-delete-user-button"
                            >
                                Delete account
                            </Button>
                        </DialogFooter>
                    </Form>
                </DialogContent>
            </Dialog>
        </div>
    </div>
</template>
