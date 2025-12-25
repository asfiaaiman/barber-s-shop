<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { CalendarCheck, Calendar, Users, Clock, CheckCircle, User, Scissors, Sparkles, TrendingUp, BarChart3, Zap } from 'lucide-vue-next';
import BarChart from '@/components/charts/BarChart.vue';
import DoughnutChart from '@/components/charts/DoughnutChart.vue';
import LineChart from '@/components/charts/LineChart.vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

const page = usePage();
const user = computed(() => page.props.auth?.user);

defineProps<{
    // User props
    totalAppointments?: number;
    upcomingCount?: number;
    completedCount?: number;
    upcomingAppointments?: Array<{
        id: number;
        barber_name: string;
        appointment_date: string;
        time_slot: string;
        service: string | null;
        status: string;
    }>;
    // Barber props
    todayCount?: number;
    todayAppointments?: Array<{
        id: number;
        user_name: string;
        time_slot: string;
        service: string | null;
    }>;
    barberCompletedCount?: number;
    barberCancelledCount?: number;
    // Admin props
    totalUsers?: number;
    totalBarbers?: number;
    todayAppointmentsCount?: number;
    pendingAppointments?: number;
    recentAppointments?: Array<{
        id: number;
        user_name: string;
        barber_name: string;
        appointment_date: string;
        time_slot: string;
        status: string;
    }>;
    appointmentsByStatus?: {
        pending: number;
        confirmed: number;
        completed: number;
        cancelled: number;
    };
    appointmentsByBarber?: Array<{
        barber_name: string;
        count: number;
    }>;
    appointmentsLast7Days?: Array<{
        date: string;
        count: number;
    }>;
}>();
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4">
            <!-- Regular User Dashboard -->
            <template v-if="user?.role === 'user'">
                <!-- Hero Section -->
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 p-8 text-white shadow-2xl">
                    <div class="relative z-10">
                        <div class="mb-4 flex items-center gap-3">
                            <div class="rounded-full bg-white/20 p-3 backdrop-blur-sm">
                                <Scissors class="h-8 w-8 text-white" />
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold">Welcome Back!</h1>
                                <p class="text-gray-300">Ready for your next fresh cut?</p>
                            </div>
                        </div>
                        <Link href="/book">
                            <Button size="lg" class="bg-[#7b5f3f] text-white hover:bg-[#654d33]">
                                <CalendarCheck class="mr-2 h-5 w-5" />
                                Book Your Appointment
                            </Button>
                        </Link>
                    </div>
                    <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>
                    <div class="absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>
                </div>

                <!-- Stats Cards -->
                <div class="grid gap-4 md:grid-cols-3">
                    <Card class="relative overflow-hidden border-2 transition-all hover:shadow-lg">
                        <div class="absolute right-0 top-0 h-24 w-24 -translate-y-1/2 translate-x-1/2 rounded-full bg-blue-500/10 blur-2xl"></div>
                        <CardHeader class="relative">
                            <CardTitle class="flex items-center gap-2 text-muted-foreground">
                                <div class="rounded-lg bg-blue-500/10 p-2">
                                    <Calendar class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                                </div>
                                Total Appointments
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="relative">
                            <div class="text-4xl font-bold">{{ totalAppointments || 0 }}</div>
                            <p class="mt-2 text-sm text-muted-foreground">All time bookings</p>
                        </CardContent>
                    </Card>

                    <Card class="relative overflow-hidden border-2 transition-all hover:shadow-lg">
                        <div class="absolute right-0 top-0 h-24 w-24 -translate-y-1/2 translate-x-1/2 rounded-full bg-amber-500/10 blur-2xl"></div>
                        <CardHeader class="relative">
                            <CardTitle class="flex items-center gap-2 text-muted-foreground">
                                <div class="rounded-lg bg-amber-500/10 p-2">
                                    <Clock class="h-5 w-5 text-amber-600 dark:text-amber-400" />
                                </div>
                                Upcoming
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="relative">
                            <div class="text-4xl font-bold">{{ upcomingCount || 0 }}</div>
                            <p class="mt-2 text-sm text-muted-foreground">Scheduled visits</p>
                        </CardContent>
                    </Card>

                    <Card class="relative overflow-hidden border-2 transition-all hover:shadow-lg">
                        <div class="absolute right-0 top-0 h-24 w-24 -translate-y-1/2 translate-x-1/2 rounded-full bg-green-500/10 blur-2xl"></div>
                        <CardHeader class="relative">
                            <CardTitle class="flex items-center gap-2 text-muted-foreground">
                                <div class="rounded-lg bg-green-500/10 p-2">
                                    <CheckCircle class="h-5 w-5 text-green-600 dark:text-green-400" />
                                </div>
                                Completed
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="relative">
                            <div class="text-4xl font-bold">{{ completedCount || 0 }}</div>
                            <p class="mt-2 text-sm text-muted-foreground">Finished services</p>
                        </CardContent>
                    </Card>
                </div>

                <!-- Upcoming Appointments -->
                <Card v-if="upcomingAppointments && upcomingAppointments.length > 0" class="border-2">
                    <CardHeader>
                        <div class="flex items-center justify-between">
                            <div>
                                <CardTitle class="flex items-center gap-2">
                                    <Scissors class="h-5 w-5 text-primary" />
                                    Upcoming Appointments
                                </CardTitle>
                                <CardDescription>Your next scheduled visits to the barbershop</CardDescription>
                            </div>
                            <Badge variant="secondary" class="text-sm">{{ upcomingAppointments.length }} scheduled</Badge>
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-3">
                            <div
                                v-for="appointment in upcomingAppointments"
                                :key="appointment.id"
                                class="group relative overflow-hidden rounded-xl border-2 bg-gradient-to-r from-background to-muted/20 p-5 transition-all hover:border-primary/50 hover:shadow-md"
                            >
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="mb-2 flex items-center gap-3">
                                            <div class="rounded-lg bg-primary/10 p-2">
                                                <Scissors class="h-4 w-4 text-primary" />
                                            </div>
                                            <div>
                                                <div class="font-semibold text-lg">{{ appointment.barber_name }}</div>
                                                <div class="flex items-center gap-2 text-sm text-muted-foreground">
                                                    <Calendar class="h-3 w-3" />
                                                    {{ appointment.appointment_date }}
                                                    <Clock class="ml-3 h-3 w-3" />
                                                    {{ appointment.time_slot }}
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="appointment.service" class="mt-2 flex items-center gap-2">
                                            <Sparkles class="h-3 w-3 text-muted-foreground" />
                                            <span class="text-sm text-muted-foreground">{{ appointment.service }}</span>
                                        </div>
                                    </div>
                                    <Badge :variant="appointment.status === 'confirmed' ? 'default' : 'secondary'" class="ml-4">
                                        {{ appointment.status }}
                                    </Badge>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <Card v-else class="border-2 border-dashed">
                    <CardContent class="flex flex-col items-center justify-center py-12 text-center">
                        <div class="mb-4 rounded-full bg-muted p-4">
                            <Calendar class="h-8 w-8 text-muted-foreground" />
                        </div>
                        <h3 class="mb-2 text-lg font-semibold">No Upcoming Appointments</h3>
                        <p class="mb-4 text-sm text-muted-foreground">Book your next appointment to get started!</p>
                        <Link href="/book">
                            <Button>
                                <CalendarCheck class="mr-2 h-4 w-4" />
                                Book Now
                            </Button>
                        </Link>
                    </CardContent>
                </Card>
            </template>

            <!-- Barber Dashboard -->
            <template v-else-if="user?.role === 'barber'">
                <!-- Hero Section -->
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#4f3c28] via-[#654d33] to-[#4f3c28] p-8 text-white shadow-2xl">
                    <div class="relative z-10">
                        <div class="mb-4 flex items-center gap-3">
                            <div class="rounded-full bg-white/20 p-3 backdrop-blur-sm">
                                <Scissors class="h-8 w-8 text-white" />
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold">{{ user?.name }}'s Barbershop</h1>
                                <p class="text-gray-200">Manage your appointments and serve your clients</p>
                            </div>
                        </div>
                        <Link href="/barber/dashboard">
                            <Button size="lg" class="bg-white text-[#4f3c28] hover:bg-gray-50">
                                <Calendar class="mr-2 h-5 w-5" />
                                View All Appointments
                            </Button>
                        </Link>
                    </div>
                    <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>
                    <div class="absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>
                </div>

                <!-- Stats Cards -->
                <div class="grid gap-4 md:grid-cols-3">
                    <Card class="relative overflow-hidden border-2 transition-all hover:shadow-lg">
                        <div class="absolute right-0 top-0 h-24 w-24 -translate-y-1/2 translate-x-1/2 rounded-full bg-blue-500/10 blur-2xl"></div>
                        <CardHeader class="relative">
                            <CardTitle class="flex items-center gap-2 text-muted-foreground">
                                <div class="rounded-lg bg-blue-500/10 p-2">
                                    <Calendar class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                                </div>
                                Total Appointments
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="relative">
                            <div class="text-4xl font-bold">{{ totalAppointments || 0 }}</div>
                            <p class="mt-2 text-sm text-muted-foreground">All time bookings</p>
                        </CardContent>
                    </Card>

                    <Card class="relative overflow-hidden border-2 transition-all hover:shadow-lg">
                        <div class="absolute right-0 top-0 h-24 w-24 -translate-y-1/2 translate-x-1/2 rounded-full bg-purple-500/10 blur-2xl"></div>
                        <CardHeader class="relative">
                            <CardTitle class="flex items-center gap-2 text-muted-foreground">
                                <div class="rounded-lg bg-purple-500/10 p-2">
                                    <TrendingUp class="h-5 w-5 text-purple-600 dark:text-purple-400" />
                                </div>
                                Upcoming
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="relative">
                            <div class="text-4xl font-bold">{{ upcomingCount || 0 }}</div>
                            <p class="mt-2 text-sm text-muted-foreground">Scheduled ahead</p>
                        </CardContent>
                    </Card>

                    <Card class="relative overflow-hidden border-2 transition-all hover:shadow-lg">
                        <div class="absolute right-0 top-0 h-24 w-24 -translate-y-1/2 translate-x-1/2 rounded-full bg-amber-500/10 blur-2xl"></div>
                        <CardHeader class="relative">
                            <CardTitle class="flex items-center gap-2 text-muted-foreground">
                                <div class="rounded-lg bg-amber-500/10 p-2">
                                    <Zap class="h-5 w-5 text-amber-600 dark:text-amber-400" />
                                </div>
                                Today
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="relative">
                            <div class="text-4xl font-bold">{{ todayCount || 0 }}</div>
                            <p class="mt-2 text-sm text-muted-foreground">Clients today</p>
                        </CardContent>
                    </Card>
                </div>

                <!-- Today's Appointments -->
                <Card v-if="todayAppointments && todayAppointments.length > 0" class="border-2">
                    <CardHeader>
                        <div class="flex items-center justify-between">
                            <div>
                                <CardTitle class="flex items-center gap-2">
                                    <Clock class="h-5 w-5 text-amber-600 dark:text-amber-400" />
                                    Today's Schedule
                                </CardTitle>
                                <CardDescription>Your appointments for today</CardDescription>
                            </div>
                            <Badge variant="secondary" class="text-sm">{{ todayAppointments.length }} appointments</Badge>
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-3">
                            <div
                                v-for="appointment in todayAppointments"
                                :key="appointment.id"
                                class="group relative overflow-hidden rounded-xl border-2 bg-gradient-to-r from-background to-[#f5ede6]/50 dark:to-[#2a2117]/20 p-5 transition-all hover:border-[#7b5f3f]/50 hover:shadow-md"
                            >
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="mb-2 flex items-center gap-3">
                                            <div class="rounded-lg bg-[#7b5f3f]/10 p-2">
                                                <User class="h-4 w-4 text-[#654d33] dark:text-[#b8956d]" />
                                            </div>
                                            <div>
                                                <div class="font-semibold text-lg">{{ appointment.user_name }}</div>
                                                <div class="flex items-center gap-2 text-sm text-muted-foreground">
                                                    <Clock class="h-3 w-3" />
                                                    {{ appointment.time_slot }}
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="appointment.service" class="mt-2 flex items-center gap-2">
                                            <Sparkles class="h-3 w-3 text-muted-foreground" />
                                            <span class="text-sm text-muted-foreground">{{ appointment.service }}</span>
                                        </div>
                                    </div>
                                    <Link :href="'/barber/dashboard'">
                                        <Button variant="outline" size="sm" class="ml-4">
                                            Manage
                                        </Button>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <Card v-else class="border-2 border-dashed">
                    <CardContent class="flex flex-col items-center justify-center py-12 text-center">
                        <div class="mb-4 rounded-full bg-muted p-4">
                            <Clock class="h-8 w-8 text-muted-foreground" />
                        </div>
                        <h3 class="mb-2 text-lg font-semibold">No Appointments Today</h3>
                        <p class="mb-4 text-sm text-muted-foreground">You have a free day! Enjoy your rest.</p>
                    </CardContent>
                </Card>

                <!-- Barber Chart -->
                <Card class="border-2">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <BarChart3 class="h-5 w-5 text-primary" />
                            Appointment Statistics
                        </CardTitle>
                        <CardDescription>Overview of your appointment performance</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <DoughnutChart
                            :labels="['Total', 'Completed', 'Cancelled']"
                            :data="[
                                totalAppointments || 0,
                                barberCompletedCount || 0,
                                barberCancelledCount || 0,
                            ]"
                            :backgroundColor="[
                                'rgba(59, 130, 246, 0.8)',
                                'rgba(16, 185, 129, 0.8)',
                                'rgba(239, 68, 68, 0.8)',
                            ]"
                        />
                    </CardContent>
                </Card>
            </template>

            <!-- Admin Dashboard -->
            <template v-else-if="user?.role === 'admin'">
                <!-- Hero Section -->
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 p-8 text-white shadow-2xl">
                    <div class="relative z-10">
                        <div class="mb-4 flex items-center gap-3">
                            <div class="rounded-full bg-white/20 p-3 backdrop-blur-sm">
                                <BarChart3 class="h-8 w-8 text-white" />
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold">Admin Dashboard</h1>
                                <p class="text-gray-300">Overview of your barbershop operations</p>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>
                    <div class="absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>
                </div>

                <!-- Stats Cards -->
                <div class="grid gap-4 md:grid-cols-4">
                    <Card class="relative overflow-hidden border-2 transition-all hover:shadow-lg">
                        <div class="absolute right-0 top-0 h-24 w-24 -translate-y-1/2 translate-x-1/2 rounded-full bg-blue-500/10 blur-2xl"></div>
                        <CardHeader class="relative">
                            <CardTitle class="flex items-center gap-2 text-muted-foreground">
                                <div class="rounded-lg bg-blue-500/10 p-2">
                                    <User class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                                </div>
                                Total Customers
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="relative">
                            <div class="text-4xl font-bold">{{ totalUsers || 0 }}</div>
                            <p class="mt-2 text-sm text-muted-foreground">Registered users</p>
                        </CardContent>
                    </Card>

                    <Card class="relative overflow-hidden border-2 transition-all hover:shadow-lg">
                        <div class="absolute right-0 top-0 h-24 w-24 -translate-y-1/2 translate-x-1/2 rounded-full bg-amber-500/10 blur-2xl"></div>
                        <CardHeader class="relative">
                            <CardTitle class="flex items-center gap-2 text-muted-foreground">
                                <div class="rounded-lg bg-[#7b5f3f]/10 p-2">
                                    <Scissors class="h-5 w-5 text-[#654d33] dark:text-[#b8956d]" />
                                </div>
                                Barbers
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="relative">
                            <div class="text-4xl font-bold">{{ totalBarbers || 0 }}</div>
                            <p class="mt-2 text-sm text-muted-foreground">Team members</p>
                        </CardContent>
                    </Card>

                    <Card class="relative overflow-hidden border-2 transition-all hover:shadow-lg">
                        <div class="absolute right-0 top-0 h-24 w-24 -translate-y-1/2 translate-x-1/2 rounded-full bg-green-500/10 blur-2xl"></div>
                        <CardHeader class="relative">
                            <CardTitle class="flex items-center gap-2 text-muted-foreground">
                                <div class="rounded-lg bg-green-500/10 p-2">
                                    <Calendar class="h-5 w-5 text-green-600 dark:text-green-400" />
                                </div>
                                Total Bookings
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="relative">
                            <div class="text-4xl font-bold">{{ totalAppointments || 0 }}</div>
                            <p class="mt-2 text-sm text-muted-foreground">All appointments</p>
                        </CardContent>
                    </Card>

                    <Card class="relative overflow-hidden border-2 transition-all hover:shadow-lg">
                        <div class="absolute right-0 top-0 h-24 w-24 -translate-y-1/2 translate-x-1/2 rounded-full bg-purple-500/10 blur-2xl"></div>
                        <CardHeader class="relative">
                            <CardTitle class="flex items-center gap-2 text-muted-foreground">
                                <div class="rounded-lg bg-purple-500/10 p-2">
                                    <Zap class="h-5 w-5 text-purple-600 dark:text-purple-400" />
                                </div>
                                Today
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="relative">
                            <div class="text-4xl font-bold">{{ todayAppointmentsCount || 0 }}</div>
                            <p class="mt-2 text-sm text-muted-foreground">Today's schedule</p>
                        </CardContent>
                    </Card>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <Card class="border-2">
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <Clock class="h-5 w-5 text-amber-600 dark:text-amber-400" />
                                Pending Appointments
                            </CardTitle>
                            <CardDescription>Awaiting confirmation</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div class="text-5xl font-bold">{{ pendingAppointments || 0 }}</div>
                            <p class="mt-2 text-sm text-muted-foreground">Need your attention</p>
                        </CardContent>
                    </Card>

                    <Card class="border-2">
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <Sparkles class="h-5 w-5 text-primary" />
                                Quick Actions
                            </CardTitle>
                            <CardDescription>Manage your barbershop</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div class="flex flex-col gap-2">
                                <Link href="/admin/users">
                                    <Button variant="outline" class="w-full justify-start">
                                        <Users class="mr-2 h-4 w-4" />
                                        View All Customers
                                    </Button>
                                </Link>
                                <Link href="/admin/appointments">
                                    <Button variant="outline" class="w-full justify-start">
                                        <Calendar class="mr-2 h-4 w-4" />
                                        View All Appointments
                                    </Button>
                                </Link>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <!-- Charts Section -->
                <div class="grid gap-4 md:grid-cols-2">
                    <Card class="border-2">
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <BarChart3 class="h-5 w-5 text-primary" />
                                Appointments by Status
                            </CardTitle>
                            <CardDescription>Distribution of appointment statuses</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <DoughnutChart
                                v-if="appointmentsByStatus"
                                :labels="['Pending', 'Confirmed', 'Completed', 'Cancelled']"
                                :data="[
                                    appointmentsByStatus.pending,
                                    appointmentsByStatus.confirmed,
                                    appointmentsByStatus.completed,
                                    appointmentsByStatus.cancelled,
                                ]"
                                :backgroundColor="[
                                    'rgba(245, 158, 11, 0.8)',
                                    'rgba(59, 130, 246, 0.8)',
                                    'rgba(16, 185, 129, 0.8)',
                                    'rgba(239, 68, 68, 0.8)',
                                ]"
                            />
                        </CardContent>
                    </Card>

                    <Card class="border-2">
                        <CardHeader>
                            <CardTitle class="flex items-center gap-2">
                                <TrendingUp class="h-5 w-5 text-primary" />
                                Appointments by Barber
                            </CardTitle>
                            <CardDescription>Number of appointments per barber</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <BarChart
                                v-if="appointmentsByBarber && appointmentsByBarber.length > 0"
                                :labels="appointmentsByBarber.map(b => b.barber_name)"
                                :datasets="[{
                                    label: 'Appointments',
                                    data: appointmentsByBarber.map(b => b.count),
                                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                                    borderColor: 'rgba(59, 130, 246, 1)',
                                }]"
                            />
                            <div v-else class="flex h-[300px] items-center justify-center text-muted-foreground">
                                No data available
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <Card class="border-2">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Calendar class="h-5 w-5 text-primary" />
                            Appointments Trend (Last 7 Days)
                        </CardTitle>
                        <CardDescription>Daily appointment count over the past week</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <LineChart
                            v-if="appointmentsLast7Days && appointmentsLast7Days.length > 0"
                            :labels="appointmentsLast7Days.map(d => d.date)"
                            :datasets="[{
                                label: 'Appointments',
                                data: appointmentsLast7Days.map(d => d.count),
                                borderColor: 'rgba(59, 130, 246, 1)',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            }]"
                        />
                        <div v-else class="flex h-[300px] items-center justify-center text-muted-foreground">
                            No data available
                        </div>
                    </CardContent>
                </Card>

                <!-- Recent Appointments -->
                <Card v-if="recentAppointments && recentAppointments.length > 0" class="border-2">
                    <CardHeader>
                        <div class="flex items-center justify-between">
                            <div>
                                <CardTitle class="flex items-center gap-2">
                                    <TrendingUp class="h-5 w-5 text-primary" />
                                    Recent Activity
                                </CardTitle>
                                <CardDescription>Latest appointments in your barbershop</CardDescription>
                            </div>
                            <Badge variant="secondary" class="text-sm">{{ recentAppointments.length }} recent</Badge>
            </div>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-3">
                            <div
                                v-for="appointment in recentAppointments"
                                :key="appointment.id"
                                class="group relative overflow-hidden rounded-xl border-2 bg-gradient-to-r from-background to-muted/20 p-5 transition-all hover:border-primary/50 hover:shadow-md"
                            >
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="mb-2 flex items-center gap-3">
                                            <div class="rounded-lg bg-primary/10 p-2">
                                                <Scissors class="h-4 w-4 text-primary" />
                                            </div>
                                            <div>
                                                <div class="font-semibold text-lg">
                                                    {{ appointment.user_name }}
                                                    <span class="text-muted-foreground"> → </span>
                                                    {{ appointment.barber_name }}
                                                </div>
                                                <div class="flex items-center gap-2 text-sm text-muted-foreground">
                                                    <Calendar class="h-3 w-3" />
                                                    {{ appointment.appointment_date }}
                                                    <Clock class="ml-3 h-3 w-3" />
                                                    {{ appointment.time_slot }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <Badge :variant="appointment.status === 'confirmed' ? 'default' : appointment.status === 'pending' ? 'secondary' : 'destructive'" class="ml-4">
                                        {{ appointment.status }}
                                    </Badge>
                                </div>
                            </div>
            </div>
                    </CardContent>
                </Card>
            </template>
        </div>
    </AppLayout>
</template>
