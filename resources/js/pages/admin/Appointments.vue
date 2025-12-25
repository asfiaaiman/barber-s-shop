<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Calendar, Users, Clock, Scissors, Phone, FileText } from 'lucide-vue-next';

const props = defineProps<{
    appointments: Array<{
        id: number;
        user_name: string;
        user_phone: string;
        barber_name: string;
        appointment_date: string;
        time_slot: string;
        service: string | null;
        status: string;
        notes: string | null;
        created_at: string;
    }>;
    barbers: Array<{
        id: number;
        name: string;
        phone: string;
    }>;
}>();
</script>

<template>
    <AppLayout>
        <Head title="Appointments Management" />

        <div class="space-y-6">
            <!-- Hero Section -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 p-8 text-white shadow-2xl">
                <div class="relative z-10">
                    <div class="mb-4 flex items-center gap-3">
                        <div class="rounded-full bg-white/20 p-3 backdrop-blur-sm">
                            <Calendar class="h-8 w-8 text-white" />
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold">Appointments Management</h1>
                            <p class="text-slate-300">View all appointments across all barbers and time slots</p>
                        </div>
                    </div>
                </div>
                <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>
                <div class="absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>
            </div>

            <!-- Appointments Table -->
            <Card class="border-2 shadow-lg">
                <CardHeader class="bg-gradient-to-r from-muted/50 to-background">
                    <div class="flex items-center justify-between">
                        <div>
                            <CardTitle class="flex items-center gap-2">
                                <Calendar class="h-5 w-5 text-primary" />
                                All Appointments
                            </CardTitle>
                            <CardDescription>
                                A comprehensive list of all appointments across all barbers and time slots
                            </CardDescription>
                        </div>
                        <Badge variant="secondary" class="text-sm">
                            {{ props.appointments.length }} appointment{{ props.appointments.length !== 1 ? 's' : '' }}
                        </Badge>
                    </div>
                </CardHeader>
                <CardContent class="p-0">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[1000px]">
                            <thead class="bg-muted/50 border-b-2">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Date</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Time</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Customer</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Phone</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Barber</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Service</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Status</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Notes</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Created</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                <tr v-if="props.appointments.length === 0">
                                    <td colspan="9" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <div class="rounded-full bg-muted p-4">
                                                <Calendar class="h-8 w-8 text-muted-foreground" />
                                            </div>
                                            <div>
                                                <p class="font-semibold">No appointments found</p>
                                                <p class="text-sm text-muted-foreground">No appointments have been booked yet</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr
                                    v-for="appointment in props.appointments"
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
                                            <Users class="h-4 w-4 text-muted-foreground" />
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
                                        <Badge variant="outline" class="font-medium">
                                            <Scissors class="mr-1 h-3 w-3" />
                                            {{ appointment.barber_name }}
                                        </Badge>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span v-if="appointment.service" class="font-medium">{{ appointment.service }}</span>
                                        <span v-else class="text-muted-foreground">N/A</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <Badge
                                            :variant="
                                                appointment.status === 'confirmed'
                                                    ? 'default'
                                                    : appointment.status === 'completed'
                                                      ? 'secondary'
                                                      : appointment.status === 'cancelled'
                                                        ? 'destructive'
                                                        : 'outline'
                                            "
                                            class="font-medium"
                                        >
                                            {{ appointment.status }}
                                        </Badge>
                                    </td>
                                    <td class="px-6 py-4 max-w-xs">
                                        <div v-if="appointment.notes" class="flex items-start gap-2">
                                            <FileText class="h-4 w-4 text-muted-foreground mt-0.5 flex-shrink-0" />
                                            <span class="truncate">{{ appointment.notes }}</span>
                                        </div>
                                        <span v-else class="text-muted-foreground">N/A</span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-muted-foreground">
                                        {{ appointment.created_at }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </CardContent>
            </Card>

            <!-- Barbers Card -->
            <Card class="border-2 shadow-lg">
                <CardHeader class="bg-gradient-to-r from-muted/50 to-background">
                    <CardTitle class="flex items-center gap-2">
                        <Scissors class="h-5 w-5 text-primary" />
                        Barbers
                    </CardTitle>
                    <CardDescription>List of all barbers in the system</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="flex flex-wrap gap-3">
                        <Badge
                            v-for="barber in props.barbers"
                            :key="barber.id"
                            variant="secondary"
                            class="text-sm px-4 py-2"
                        >
                            <Scissors class="mr-2 h-4 w-4" />
                            {{ barber.name }} - {{ barber.phone }}
                        </Badge>
                        <span v-if="props.barbers.length === 0" class="text-sm text-muted-foreground">
                            No barbers found
                        </span>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
