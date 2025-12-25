<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import InputError from '@/components/InputError.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { ref } from 'vue';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Plus, Edit, Trash2, Scissors, Calendar, Clock, User, Sparkles, Phone, BarChart3 } from 'lucide-vue-next';
import DoughnutChart from '@/components/charts/DoughnutChart.vue';

const props = defineProps<{
    appointments: Array<{
        id: number;
        user_id: number;
        user_name: string;
        user_phone: string;
        appointment_date: string;
        time_slot: string;
        service: string | null;
        status: string;
        notes: string | null;
        created_at: string;
    }>;
    customers: Array<{
        id: number;
        name: string;
        phone: string;
    }>;
    success?: string;
    totalAppointments?: number;
    completedCount?: number;
    cancelledCount?: number;
}>();

const showAddDialog = ref(false);
const showEditDialog = ref(false);
const editingAppointment = ref<number | null>(null);

const addForm = useForm({
    user_id: '',
    appointment_date: '',
    time_slot: '',
    service: '',
    notes: '',
});

const editForm = useForm({
    user_id: '',
    appointment_date: '',
    time_slot: '',
    service: '',
    notes: '',
    status: 'confirmed',
});

const openAddDialog = () => {
    addForm.reset();
    showAddDialog.value = true;
};

const openEditDialog = (appointment: any) => {
    editingAppointment.value = appointment.id;
    editForm.reset();
    editForm.user_id = appointment.user_id || '';
    editForm.appointment_date = appointment.appointment_date;
    editForm.time_slot = appointment.time_slot;
    editForm.service = appointment.service || '';
    editForm.notes = appointment.notes || '';
    editForm.status = appointment.status;
    showEditDialog.value = true;
};

const closeEditDialog = () => {
    showEditDialog.value = false;
    editingAppointment.value = null;
    editForm.reset();
};

const handleAddSubmit = () => {
    addForm.post('/barber/appointments', {
        onSuccess: () => {
            showAddDialog.value = false;
            addForm.reset();
        },
    });
};

const handleEditSubmit = (appointmentId: number) => {
    editForm.put(`/barber/appointments/${appointmentId}`, {
        onSuccess: () => {
            closeEditDialog();
        },
    });
};

const handleDelete = (appointmentId: number) => {
    if (confirm('Are you sure you want to cancel this appointment?')) {
        router.delete(`/barber/appointments/${appointmentId}`, {
            onSuccess: () => {
                // Success handled by redirect
            },
        });
    }
};

const today = new Date().toISOString().split('T')[0];

const statusVariant = (status: string) => {
    switch (status) {
        case 'confirmed':
            return 'default';
        case 'completed':
            return 'secondary';
        case 'cancelled':
            return 'destructive';
        default:
            return 'outline';
    }
};
</script>

<template>
    <AppLayout>
        <Head title="My Appointments" />

        <div class="space-y-6">
            <!-- Hero Section -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-amber-900 via-amber-800 to-amber-900 p-8 text-white shadow-2xl">
                <div class="relative z-10">
                    <div class="mb-4 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="rounded-full bg-white/20 p-3 backdrop-blur-sm">
                                <Scissors class="h-8 w-8 text-white" />
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold">My Appointments</h1>
                                <p class="text-amber-200">Manage your schedule and serve your clients</p>
                            </div>
                        </div>
                        <Dialog v-model:open="showAddDialog">
                            <DialogTrigger as-child>
                                <Button @click="openAddDialog" size="lg" class="bg-white text-amber-900 hover:bg-amber-50">
                                    <Plus class="mr-2 h-5 w-5" />
                                    Add Appointment
                                </Button>
                            </DialogTrigger>
                            <DialogContent class="max-w-2xl">
                                <DialogHeader>
                                    <DialogTitle class="flex items-center gap-2">
                                        <Plus class="h-5 w-5 text-primary" />
                                        Add New Appointment
                                    </DialogTitle>
                                    <DialogDescription>
                                        Create a new appointment for a customer
                                    </DialogDescription>
                                </DialogHeader>
                                <form @submit.prevent="handleAddSubmit" class="space-y-4">
                                    <div class="grid gap-3">
                                        <Label for="add_user_id" class="flex items-center gap-2 font-semibold">
                                            <User class="h-4 w-4 text-primary" />
                                            Customer *
                                        </Label>
                                        <select
                                            id="add_user_id"
                                            v-model="addForm.user_id"
                                            required
                                            class="flex h-11 w-full rounded-lg border-2 border-input bg-background px-4 py-2 text-base shadow-sm transition-all focus-visible:border-primary focus-visible:ring-4 focus-visible:ring-primary/20"
                                            :class="{
                                                'border-destructive ring-4 ring-destructive/20': addForm.errors.user_id,
                                            }"
                                        >
                                            <option value="">Select a customer...</option>
                                            <option
                                                v-for="customer in props.customers"
                                                :key="customer.id"
                                                :value="customer.id"
                                            >
                                                {{ customer.name }} - {{ customer.phone }}
                                            </option>
                                        </select>
                                        <InputError :message="addForm.errors.user_id" />
                                    </div>

                                    <div class="grid gap-3">
                                        <Label for="add_appointment_date" class="flex items-center gap-2 font-semibold">
                                            <Calendar class="h-4 w-4 text-primary" />
                                            Date *
                                        </Label>
                                        <Input
                                            id="add_appointment_date"
                                            v-model="addForm.appointment_date"
                                            type="date"
                                            required
                                            :min="today"
                                            class="h-11 border-2"
                                            :error="addForm.errors.appointment_date"
                                        />
                                        <InputError :message="addForm.errors.appointment_date" />
                                    </div>

                                    <div class="grid gap-3">
                                        <Label for="add_time_slot" class="flex items-center gap-2 font-semibold">
                                            <Clock class="h-4 w-4 text-primary" />
                                            Time Slot *
                                        </Label>
                                        <Input
                                            id="add_time_slot"
                                            v-model="addForm.time_slot"
                                            type="text"
                                            required
                                            placeholder="e.g., 10:00"
                                            class="h-11 border-2"
                                            :error="addForm.errors.time_slot"
                                        />
                                        <InputError :message="addForm.errors.time_slot" />
                                    </div>

                                    <div class="grid gap-3">
                                        <Label for="add_service" class="font-semibold">Service</Label>
                                        <Input
                                            id="add_service"
                                            v-model="addForm.service"
                                            type="text"
                                            placeholder="e.g., Haircut, Beard Trim"
                                            class="h-11 border-2"
                                            :error="addForm.errors.service"
                                        />
                                        <InputError :message="addForm.errors.service" />
                                    </div>

                                    <div class="grid gap-3">
                                        <Label for="add_notes" class="font-semibold">Notes</Label>
                                        <textarea
                                            id="add_notes"
                                            v-model="addForm.notes"
                                            rows="3"
                                            placeholder="Any special notes..."
                                            class="flex min-h-[80px] w-full rounded-lg border-2 border-input bg-background px-4 py-3 text-base shadow-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-primary/20 transition-all"
                                        ></textarea>
                                        <InputError :message="addForm.errors.notes" />
                                    </div>

                                    <div class="flex justify-end gap-2 pt-2">
                                        <Button
                                            type="button"
                                            variant="outline"
                                            @click="showAddDialog = false"
                                        >
                                            Cancel
                                        </Button>
                                        <Button type="submit" :disabled="addForm.processing">
                                            <Spinner v-if="addForm.processing" class="mr-2" />
                                            Create Appointment
                                        </Button>
                                    </div>
                                </form>
                            </DialogContent>
                        </Dialog>
                    </div>
                </div>
                <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>
                <div class="absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>
            </div>

            <!-- Success Message -->
            <div
                v-if="props.success"
                class="flex items-center gap-3 rounded-xl border-2 border-green-500/50 bg-gradient-to-r from-green-50 to-green-100/50 p-4 text-green-800 dark:from-green-900/20 dark:to-green-800/10 dark:text-green-200"
            >
                <span class="font-medium">{{ props.success }}</span>
            </div>

            <!-- Appointments Table -->
            <Card class="border-2 shadow-lg">
                <CardHeader class="bg-gradient-to-r from-muted/50 to-background">
                    <div class="flex items-center justify-between">
                        <div>
                            <CardTitle class="flex items-center gap-2">
                                <Calendar class="h-5 w-5 text-primary" />
                                Upcoming Appointments
                            </CardTitle>
                            <CardDescription>
                                View and manage all your scheduled appointments
                            </CardDescription>
                        </div>
                        <Badge variant="secondary" class="text-sm">
                            {{ appointments.length }} appointment{{ appointments.length !== 1 ? 's' : '' }}
                        </Badge>
                    </div>
                </CardHeader>
                <CardContent class="p-0">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-muted/50 border-b-2">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Date</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Time</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Customer</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Phone</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Service</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Status</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                <tr v-if="appointments.length === 0">
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <div class="rounded-full bg-muted p-4">
                                                <Calendar class="h-8 w-8 text-muted-foreground" />
                                            </div>
                                            <div>
                                                <p class="font-semibold">No upcoming appointments</p>
                                                <p class="text-sm text-muted-foreground">Add your first appointment to get started</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr
                                    v-for="appointment in appointments"
                                    :key="appointment.id"
                                    class="group transition-colors hover:bg-muted/30"
                                >
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <Calendar class="h-4 w-4 text-muted-foreground" />
                                            <span class="font-medium">{{ appointment.appointment_date }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <Clock class="h-4 w-4 text-muted-foreground" />
                                            <span>{{ appointment.time_slot }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <User class="h-4 w-4 text-muted-foreground" />
                                            <span class="font-medium">{{ appointment.user_name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <Phone class="h-4 w-4 text-muted-foreground" />
                                            <span>{{ appointment.user_phone }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div v-if="appointment.service" class="flex items-center gap-2">
                                            <Sparkles class="h-4 w-4 text-muted-foreground" />
                                            <span>{{ appointment.service }}</span>
                                        </div>
                                        <span v-else class="text-muted-foreground">N/A</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <Badge :variant="statusVariant(appointment.status)" class="font-medium">
                                            {{ appointment.status }}
                                        </Badge>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <Dialog v-model:open="showEditDialog">
                                                <DialogTrigger as-child>
                                                    <Button
                                                        variant="ghost"
                                                        size="sm"
                                                        @click="openEditDialog(appointment)"
                                                        class="h-9 w-9 p-0"
                                                    >
                                                        <Edit class="h-4 w-4" />
                                                    </Button>
                                                </DialogTrigger>
                                                <DialogContent class="max-w-2xl">
                                                    <DialogHeader>
                                                        <DialogTitle class="flex items-center gap-2">
                                                            <Edit class="h-5 w-5 text-primary" />
                                                            Edit Appointment
                                                        </DialogTitle>
                                                        <DialogDescription>
                                                            Update appointment details
                                                        </DialogDescription>
                                                    </DialogHeader>
                                                    <form @submit.prevent="handleEditSubmit(editingAppointment!)" class="space-y-4">
                                                        <div class="grid gap-3">
                                                            <Label for="edit_user_id" class="flex items-center gap-2 font-semibold">
                                                                <User class="h-4 w-4 text-primary" />
                                                                Customer *
                                                            </Label>
                                                            <select
                                                                id="edit_user_id"
                                                                v-model="editForm.user_id"
                                                                required
                                                                class="flex h-11 w-full rounded-lg border-2 border-input bg-background px-4 py-2 text-base shadow-sm transition-all focus-visible:border-primary focus-visible:ring-4 focus-visible:ring-primary/20"
                                                            >
                                                                <option value="">Select a customer...</option>
                                                                <option
                                                                    v-for="customer in props.customers"
                                                                    :key="customer.id"
                                                                    :value="customer.id"
                                                                >
                                                                    {{ customer.name }} - {{ customer.phone }}
                                                                </option>
                                                            </select>
                                                            <InputError :message="editForm.errors.user_id" />
                                                        </div>

                                                        <div class="grid gap-3">
                                                            <Label for="edit_appointment_date" class="flex items-center gap-2 font-semibold">
                                                                <Calendar class="h-4 w-4 text-primary" />
                                                                Date *
                                                            </Label>
                                                            <Input
                                                                id="edit_appointment_date"
                                                                v-model="editForm.appointment_date"
                                                                type="date"
                                                                required
                                                                :min="today"
                                                                class="h-11 border-2"
                                                                :error="editForm.errors.appointment_date"
                                                            />
                                                            <InputError :message="editForm.errors.appointment_date" />
                                                        </div>

                                                        <div class="grid gap-3">
                                                            <Label for="edit_time_slot" class="flex items-center gap-2 font-semibold">
                                                                <Clock class="h-4 w-4 text-primary" />
                                                                Time Slot *
                                                            </Label>
                                                            <Input
                                                                id="edit_time_slot"
                                                                v-model="editForm.time_slot"
                                                                type="text"
                                                                required
                                                                placeholder="e.g., 10:00"
                                                                class="h-11 border-2"
                                                                :error="editForm.errors.time_slot"
                                                            />
                                                            <InputError :message="editForm.errors.time_slot" />
                                                        </div>

                                                        <div class="grid gap-3">
                                                            <Label for="edit_service" class="font-semibold">Service</Label>
                                                            <Input
                                                                id="edit_service"
                                                                v-model="editForm.service"
                                                                type="text"
                                                                placeholder="e.g., Haircut, Beard Trim"
                                                                class="h-11 border-2"
                                                                :error="editForm.errors.service"
                                                            />
                                                            <InputError :message="editForm.errors.service" />
                                                        </div>

                                                        <div class="grid gap-3">
                                                            <Label for="edit_notes" class="font-semibold">Notes</Label>
                                                            <textarea
                                                                id="edit_notes"
                                                                v-model="editForm.notes"
                                                                rows="3"
                                                                placeholder="Any special notes..."
                                                                class="flex min-h-[80px] w-full rounded-lg border-2 border-input bg-background px-4 py-3 text-base shadow-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-primary/20 transition-all"
                                                            ></textarea>
                                                            <InputError :message="editForm.errors.notes" />
                                                        </div>

                                                        <div class="grid gap-3">
                                                            <Label for="edit_status" class="font-semibold">Status</Label>
                                                            <select
                                                                id="edit_status"
                                                                v-model="editForm.status"
                                                                class="flex h-11 w-full rounded-lg border-2 border-input bg-background px-4 py-2 text-base shadow-sm transition-all focus-visible:border-primary focus-visible:ring-4 focus-visible:ring-primary/20"
                                                            >
                                                                <option value="pending">Pending</option>
                                                                <option value="confirmed">Confirmed</option>
                                                                <option value="completed">Completed</option>
                                                                <option value="cancelled">Cancelled</option>
                                                            </select>
                                                            <InputError :message="editForm.errors.status" />
                                                        </div>

                                                        <div class="flex justify-end gap-2 pt-2">
                                                            <Button
                                                                type="button"
                                                                variant="outline"
                                                                @click="closeEditDialog"
                                                            >
                                                                Cancel
                                                            </Button>
                                                            <Button type="submit" :disabled="editForm.processing">
                                                                <Spinner v-if="editForm.processing" class="mr-2" />
                                                                Update Appointment
                                                            </Button>
                                                        </div>
                                                    </form>
                                                </DialogContent>
                                            </Dialog>

                                            <Button
                                                variant="ghost"
                                                size="sm"
                                                @click="handleDelete(appointment.id)"
                                                class="h-9 w-9 p-0 text-destructive hover:text-destructive"
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </Button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </CardContent>
            </Card>

            <!-- Chart Section -->
            <Card class="border-2 shadow-lg">
                <CardHeader class="bg-gradient-to-r from-muted/50 to-background">
                    <CardTitle class="flex items-center gap-2">
                        <BarChart3 class="h-5 w-5 text-primary" />
                        Appointment Statistics
                    </CardTitle>
                    <CardDescription>
                        Overview of your appointment performance
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <DoughnutChart
                        :labels="['Total', 'Completed', 'Cancelled']"
                        :data="[
                            props.totalAppointments || 0,
                            props.completedCount || 0,
                            props.cancelledCount || 0,
                        ]"
                        :backgroundColor="[
                            'rgba(59, 130, 246, 0.8)',
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(239, 68, 68, 0.8)',
                        ]"
                    />
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
