<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AuthBase from '@/layouts/AuthLayout.vue';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Scissors, Phone, Lock, LogIn } from 'lucide-vue-next';

defineProps<{
    status?: string;
    canResetPassword: boolean;
    canRegister: boolean;
}>();

const form = useForm({
    phone: '',
    password: '',
    remember: false,
});

const showErrors = ref(false);

const phoneError = computed((): string | undefined => {
    if (!showErrors.value && !form.errors.phone) return undefined;
    if (!form.phone.trim()) return 'The phone field is required.';
    if (form.phone.length !== 10) return 'The phone must be exactly 10 characters.';
    if (!/^05\d{8}$/.test(form.phone)) return 'The phone must be 10 digits starting with 05.';
    return form.errors.phone || undefined;
});

const passwordError = computed((): string | undefined => {
    if (!showErrors.value && !form.errors.password) return undefined;
    if (!form.password) return 'The password field is required.';
    return form.errors.password || undefined;
});

const validateForm = () => {
    showErrors.value = true;
    
    if (phoneError.value || passwordError.value) {
        return false;
    }
    
    return true;
};

const handleSubmit = (e: Event) => {
    e.preventDefault();
    
    if (!validateForm()) {
        return;
    }
    
    form.post(store.url(), {
        onFinish: () => {
            form.reset('password');
        },
    });
};
</script>

<template>
    <AuthBase
        title="Welcome Back"
        description="Log in to your barbershop account"
    >
        <Head title="Log in" />

        <div class="space-y-6">
            <!-- Hero Section -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 p-6 text-white shadow-2xl">
                <div class="relative z-10 text-center">
                    <div class="mb-4 flex justify-center">
                        <div class="rounded-full bg-white/20 p-4 backdrop-blur-sm">
                            <Scissors class="h-10 w-10 text-white" />
                        </div>
                    </div>
                    <h1 class="text-2xl font-bold">Welcome Back!</h1>
                    <p class="text-slate-300">Sign in to manage your appointments</p>
                </div>
                <div class="absolute -right-16 -top-16 h-48 w-48 rounded-full bg-white/5 blur-3xl"></div>
                <div class="absolute -bottom-16 -left-16 h-48 w-48 rounded-full bg-white/5 blur-3xl"></div>
            </div>

            <!-- Success Message -->
            <div
                v-if="status"
                class="flex items-center gap-3 rounded-xl border-2 border-green-500/50 bg-gradient-to-r from-green-50 to-green-100/50 p-4 text-green-800 dark:from-green-900/20 dark:to-green-800/10 dark:text-green-200"
            >
                <span class="font-medium">{{ status }}</span>
            </div>

            <!-- Login Form -->
            <Card class="border-2 shadow-lg">
                <CardHeader class="bg-gradient-to-r from-muted/50 to-background">
                    <CardTitle class="flex items-center gap-2">
                        <LogIn class="h-5 w-5 text-primary" />
                        Sign In
                    </CardTitle>
                    <CardDescription>
                        Enter your phone number and password to access your account
                    </CardDescription>
                </CardHeader>
                <CardContent class="pt-6">
                    <form
                        @submit="handleSubmit"
                        class="flex flex-col gap-6"
                    >
                        <div class="grid gap-6">
                            <div class="grid gap-3">
                                <Label for="phone" class="flex items-center gap-2 text-base font-semibold">
                                    <Phone class="h-4 w-4 text-primary" />
                                    Phone Number
                                </Label>
                                <Input
                                    id="phone"
                                    v-model="form.phone"
                                    type="tel"
                                    name="phone"
                                    required
                                    autofocus
                                    :tabindex="1"
                                    autocomplete="tel"
                                    placeholder="05XXXXXXXX"
                                    maxlength="10"
                                    pattern="05[0-9]{8}"
                                    title="Phone number must be 10 digits starting with 05"
                                    class="h-11 border-2"
                                    :error="phoneError"
                                />
                                <InputError :message="phoneError" />
                            </div>

                            <div class="grid gap-3">
                                <div class="flex items-center justify-between">
                                    <Label for="password" class="flex items-center gap-2 text-base font-semibold">
                                        <Lock class="h-4 w-4 text-primary" />
                                        Password
                                    </Label>
                                    <TextLink
                                        v-if="canResetPassword"
                                        :href="request()"
                                        class="text-sm"
                                        :tabindex="5"
                                    >
                                        Forgot password?
                                    </TextLink>
                                </div>
                                <Input
                                    id="password"
                                    v-model="form.password"
                                    type="password"
                                    name="password"
                                    required
                                    :tabindex="2"
                                    autocomplete="current-password"
                                    placeholder="Enter your password"
                                    class="h-11 border-2"
                                    :error="passwordError"
                                />
                                <InputError :message="passwordError" />
                            </div>

                            <div class="flex items-center justify-between">
                                <Label for="remember" class="flex items-center space-x-3 cursor-pointer">
                                    <Checkbox id="remember" v-model="form.remember" name="remember" :tabindex="3" />
                                    <span>Remember me</span>
                                </Label>
                            </div>

                            <Button
                                type="submit"
                                size="lg"
                                class="mt-2 w-full bg-gradient-to-r from-primary to-primary/90 hover:from-primary/90 hover:to-primary text-base font-semibold shadow-lg"
                                :tabindex="4"
                                :disabled="form.processing"
                                data-test="login-button"
                            >
                                <Spinner v-if="form.processing" class="mr-2" />
                                <LogIn v-else class="mr-2 h-5 w-5" />
                                Log in
                            </Button>
                        </div>

                        <div
                            class="text-center text-sm text-muted-foreground"
                            v-if="canRegister"
                        >
                            Don't have an account?
                            <TextLink :href="register()" :tabindex="5" class="font-semibold text-primary">Sign up</TextLink>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AuthBase>
</template>
