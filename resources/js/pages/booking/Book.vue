<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import InputError from '@/components/InputError.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { ref, computed, watch } from 'vue';
import axios from 'axios';
import { Scissors, Calendar, Clock, Sparkles, CheckCircle2 } from 'lucide-vue-next';

const props = defineProps<{
    barbers: Array<{
        id: number;
        name: string;
        phone: string;
    }>;
    success?: string;
}>();

const form = useForm({
    barber_id: '',
    appointment_date: '',
    time_slot: '',
    service: '',
    notes: '',
});

const availableSlots = ref<Array<{ value: string; label: string }>>([]);
const loadingSlots = ref(false);
const selectedBarber = computed(() => form.barber_id);
const selectedDate = computed(() => form.appointment_date);

watch([selectedBarber, selectedDate], ([barberId, date]) => {
    if (barberId && date) {
        fetchAvailableSlots(barberId, date);
    } else {
        availableSlots.value = [];
        form.time_slot = '';
    }
});

const fetchAvailableSlots = async (barberId: string, date: string) => {
    if (!barberId || !date) return;

    loadingSlots.value = true;
    try {
        const response = await axios.get('/book/available-slots', {
            params: {
                barber_id: barberId,
                appointment_date: date,
            },
        });
        availableSlots.value = Array.isArray(response.data) ? response.data : (response.data?.available_slots || []);
        if (form.time_slot && !availableSlots.value.find(slot => slot.value === form.time_slot)) {
            form.time_slot = '';
        }
    } catch (error) {
        console.error('Error fetching available slots:', error);
        availableSlots.value = [];
    } finally {
        loadingSlots.value = false;
    }
};

const handleSubmit = () => {
    form.post('/book', {
        onSuccess: () => {
            form.reset();
            availableSlots.value = [];
        },
    });
};

const today = new Date().toISOString().split('T')[0];
const selectedBarberName = computed(() => {
    const barber = props.barbers.find((b: { id: number }) => b.id.toString() === form.barber_id);
    return barber ? barber.name : null;
});
</script>

<template>
    <AppLayout>
        <Head title="Book Appointment" />

        <div class="space-y-6">
            <!-- Hero Section -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-900 via-blue-800 to-blue-900 p-8 text-white shadow-2xl">
                <div class="relative z-10">
                    <div class="mb-4 flex items-center gap-3">
                        <div class="rounded-full bg-white/20 p-3 backdrop-blur-sm">
                            <Scissors class="h-8 w-8 text-white" />
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold">Book Your Appointment</h1>
                            <p class="text-blue-200">Schedule your visit to the barbershop</p>
                        </div>
                    </div>
                </div>
                <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>
                <div class="absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>
            </div>

            <!-- Success Message -->
            <div
                v-if="$page.props.success"
                class="flex items-center gap-3 rounded-xl border-2 border-green-500/50 bg-gradient-to-r from-green-50 to-green-100/50 p-4 text-green-800 dark:from-green-900/20 dark:to-green-800/10 dark:text-green-200"
            >
                <CheckCircle2 class="h-5 w-5 flex-shrink-0" />
                <p class="font-medium">{{ $page.props.success }}</p>
            </div>

            <!-- Booking Form -->
            <Card class="border-2 shadow-lg">
                <CardHeader class="bg-gradient-to-r from-muted/50 to-background">
                    <CardTitle class="flex items-center gap-2">
                        <Calendar class="h-5 w-5 text-primary" />
                        Appointment Details
                    </CardTitle>
                    <CardDescription>
                        Select your preferred barber, date, and time slot
                    </CardDescription>
                </CardHeader>
                <CardContent class="pt-6">
                    <form @submit.prevent="handleSubmit" class="space-y-6">
                        <!-- Barber Selection -->
                        <div class="grid gap-3">
                            <Label for="barber_id" class="flex items-center gap-2 text-base font-semibold">
                                <Scissors class="h-4 w-4 text-primary" />
                                Choose Your Barber *
                            </Label>
                            <select
                                id="barber_id"
                                v-model="form.barber_id"
                                required
                                class="flex h-11 w-full rounded-lg border-2 border-input bg-background px-4 py-2 text-base shadow-sm transition-all focus-visible:border-primary focus-visible:ring-4 focus-visible:ring-primary/20 disabled:cursor-not-allowed disabled:opacity-50"
                                :class="{
                                    'border-destructive ring-4 ring-destructive/20': form.errors.barber_id,
                                }"
                            >
                                <option value="">Select a barber...</option>
                                <option
                                    v-for="barber in props.barbers"
                                    :key="barber.id"
                                    :value="barber.id"
                                >
                                    {{ barber.name }} - {{ barber.phone }}
                                </option>
                            </select>
                            <InputError :message="form.errors.barber_id" />
                            <p v-if="selectedBarberName" class="text-sm text-muted-foreground">
                                Selected: <span class="font-medium text-foreground">{{ selectedBarberName }}</span>
                            </p>
                        </div>

                        <!-- Date Selection -->
                        <div class="grid gap-3">
                            <Label for="appointment_date" class="flex items-center gap-2 text-base font-semibold">
                                <Calendar class="h-4 w-4 text-primary" />
                                Choose Date *
                            </Label>
                            <Input
                                id="appointment_date"
                                v-model="form.appointment_date"
                                type="date"
                                required
                                :min="today"
                                class="h-11 border-2"
                                :class="{
                                    'border-destructive ring-4 ring-destructive/20': form.errors.appointment_date,
                                }"
                            />
                            <InputError :message="form.errors.appointment_date" />
                        </div>

                        <!-- Time Slot Selection -->
                        <div class="grid gap-3">
                            <Label for="time_slot" class="flex items-center gap-2 text-base font-semibold">
                                <Clock class="h-4 w-4 text-primary" />
                                Choose Time Slot *
                            </Label>
                            <div v-if="loadingSlots" class="flex items-center gap-3 rounded-lg border-2 border-muted bg-muted/30 p-4">
                                <Spinner />
                                <span class="text-sm text-muted-foreground">Loading available time slots...</span>
                            </div>
                            <select
                                v-else
                                id="time_slot"
                                v-model="form.time_slot"
                                required
                                :disabled="!form.barber_id || !form.appointment_date || availableSlots.length === 0"
                                class="flex h-11 w-full rounded-lg border-2 border-input bg-background px-4 py-2 text-base shadow-sm transition-all focus-visible:border-primary focus-visible:ring-4 focus-visible:ring-primary/20 disabled:cursor-not-allowed disabled:opacity-50"
                                :class="{
                                    'border-destructive ring-4 ring-destructive/20': form.errors.time_slot,
                                }"
                            >
                                <option value="">
                                    {{
                                        !form.barber_id || !form.appointment_date
                                            ? 'Please select barber and date first'
                                            : availableSlots.length === 0
                                              ? 'No available slots for this date'
                                              : 'Select a time slot'
                                    }}
                                </option>
                                <option
                                    v-for="slot in availableSlots"
                                    :key="slot.value"
                                    :value="slot.value"
                                >
                                    {{ slot.label }}
                                </option>
                            </select>
                            <InputError :message="form.errors.time_slot" />
                            <div v-if="form.barber_id && form.appointment_date && availableSlots.length > 0" class="flex items-center gap-2 rounded-lg bg-primary/10 p-3">
                                <Sparkles class="h-4 w-4 text-primary" />
                                <p class="text-sm font-medium">
                                    {{ availableSlots.length }} available time slot{{ availableSlots.length !== 1 ? 's' : '' }}
                                </p>
                            </div>
                        </div>

                        <!-- Service (Optional) -->
                        <div class="grid gap-3">
                            <Label for="service" class="text-base font-semibold">
                                Service Type (Optional)
                            </Label>
                            <Input
                                id="service"
                                v-model="form.service"
                                type="text"
                                placeholder="e.g., Haircut, Beard Trim, Full Service..."
                                maxlength="255"
                                class="h-11 border-2"
                            />
                            <InputError :message="form.errors.service" />
                        </div>

                        <!-- Notes (Optional) -->
                        <div class="grid gap-3">
                            <Label for="notes" class="text-base font-semibold">
                                Special Requests (Optional)
                            </Label>
                            <textarea
                                id="notes"
                                v-model="form.notes"
                                rows="4"
                                placeholder="Any special requests, styling preferences, or notes for your barber..."
                                maxlength="1000"
                                class="flex min-h-[100px] w-full rounded-lg border-2 border-input bg-background px-4 py-3 text-base shadow-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-primary/20 transition-all"
                                :class="{
                                    'border-destructive ring-4 ring-destructive/20': form.errors.notes,
                                }"
                            ></textarea>
                            <InputError :message="form.errors.notes" />
                        </div>

                        <div class="pt-4">
                            <Button
                                type="submit"
                                size="lg"
                                class="w-full bg-gradient-to-r from-primary to-primary/90 hover:from-primary/90 hover:to-primary text-lg font-semibold shadow-lg"
                                :disabled="form.processing || !form.barber_id || !form.appointment_date || !form.time_slot"
                            >
                                <Spinner v-if="form.processing" class="mr-2" />
                                <Calendar class="mr-2 h-5 w-5" />
                                Confirm Booking
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
