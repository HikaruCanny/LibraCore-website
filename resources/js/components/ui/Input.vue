<script setup lang="ts">
import { cn } from '@/lib/utils';

withDefaults(
    defineProps<{
        modelValue?: string | number;
        type?: string;
        id?: string;
        name?: string;
        placeholder?: string;
        disabled?: boolean;
        required?: boolean;
        class?: string;
    }>(),
    {
        modelValue: '',
        type: 'text',
        disabled: false,
        required: false,
    },
);

defineEmits<{
    'update:modelValue': [value: string];
}>();
</script>

<template>
    <input
        :id="id"
        :name="name"
        :type="type"
        :value="modelValue"
        :placeholder="placeholder"
        :disabled="disabled"
        :required="required"
        :class="
            cn(
                'h-10 w-full rounded-[var(--radius-control)] border border-slate-200 bg-white px-3 text-sm text-ink placeholder:text-slate-400 focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20 disabled:cursor-not-allowed disabled:bg-slate-50',
                $props.class,
            )
        "
        @input="
            $emit(
                'update:modelValue',
                ($event.target as HTMLInputElement).value,
            )
        "
    />
</template>
