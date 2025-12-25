<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Users, Calendar, Clock, Scissors, Phone, Mail } from 'lucide-vue-next';

const props = defineProps<{
    users: Array<{
        id: number;
        name: string;
        phone: string;
        email: string | null;
        appointments: Array<{
            id: number;
            barber_name: string;
            appointment_date: string;
            time_slot: string;
            service: string | null;
            status: string;
        }>;
        appointments_count: number;
    }>;
}>();
</script>

<template>
    <AppLayout>
        <Head title="Users Management" />

        <div class="space-y-6">
            <!-- Hero Section -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 p-8 text-white shadow-2xl">
                <div class="relative z-10">
                    <div class="mb-4 flex items-center gap-3">
                        <div class="rounded-full bg-white/20 p-3 backdrop-blur-sm">
                            <Users class="h-8 w-8 text-white" />
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold">Users Management</h1>
                            <p class="text-slate-300">View all customers and their appointment history</p>
                        </div>
                    </div>
                </div>
                <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>
                <div class="absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>
            </div>

            <!-- Users Table -->
            <Card class="border-2 shadow-lg">
                <CardHeader class="bg-gradient-to-r from-muted/50 to-background">
                    <div class="flex items-center justify-between">
                        <div>
                            <CardTitle class="flex items-center gap-2">
                                <Users class="h-5 w-5 text-primary" />
                                All Customers
                            </CardTitle>
                            <CardDescription>
                                A comprehensive list of all registered users with their appointment details
                            </CardDescription>
                        </div>
                        <Badge variant="secondary" class="text-sm">
                            {{ props.users.length }} customer{{ props.users.length !== 1 ? 's' : '' }}
                        </Badge>
                    </div>
                </CardHeader>
                <CardContent class="p-0">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-muted/50 border-b-2">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Name</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Phone</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Email</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Appointments</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Details</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                <tr v-if="props.users.length === 0">
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <div class="rounded-full bg-muted p-4">
                                                <Users class="h-8 w-8 text-muted-foreground" />
                                            </div>
                                            <div>
                                                <p class="font-semibold">No users found</p>
                                                <p class="text-sm text-muted-foreground">No customers have registered yet</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <template v-for="user in props.users" :key="user.id">
                                    <tr class="group transition-colors hover:bg-muted/30">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <div class="rounded-full bg-primary/10 p-2">
                                                    <Users class="h-4 w-4 text-primary" />
                                                </div>
                                                <span class="font-semibold">{{ user.name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <Phone class="h-4 w-4 text-muted-foreground" />
                                                <span>{{ user.phone }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div v-if="user.email" class="flex items-center gap-2">
                                                <Mail class="h-4 w-4 text-muted-foreground" />
                                                <span>{{ user.email }}</span>
                                            </div>
                                            <span v-else class="text-muted-foreground">N/A</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <Badge variant="secondary" class="font-medium">
                                                {{ user.appointments_count }}
                                            </Badge>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div v-if="user.appointments.length > 0" class="space-y-2">
                                                <div
                                                    v-for="appointment in user.appointments"
                                                    :key="appointment.id"
                                                    class="rounded-lg border-2 bg-gradient-to-r from-background to-muted/20 p-3"
                                                >
                                                    <div class="flex items-center gap-2 mb-2">
                                                        <Scissors class="h-4 w-4 text-primary" />
                                                        <span class="font-semibold">{{ appointment.barber_name }}</span>
                                                    </div>
                                                    <div class="flex items-center gap-3 text-sm text-muted-foreground">
                                                        <div class="flex items-center gap-1">
                                                            <Calendar class="h-3 w-3" />
                                                            {{ appointment.appointment_date }}
                                                        </div>
                                                        <div class="flex items-center gap-1">
                                                            <Clock class="h-3 w-3" />
                                                            {{ appointment.time_slot }}
                                                        </div>
                                                    </div>
                                                    <div v-if="appointment.service" class="mt-2 text-sm text-muted-foreground">
                                                        Service: {{ appointment.service }}
                                                    </div>
                                                    <div class="mt-2">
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
                                                            class="text-xs"
                                                        >
                                                            {{ appointment.status }}
                                                        </Badge>
                                                    </div>
                                                </div>
                                            </div>
                                            <span v-else class="text-sm text-muted-foreground">No appointments</span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
