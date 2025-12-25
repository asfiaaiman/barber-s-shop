<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AuthBase from '@/layouts/AuthLayout.vue';
import { login } from '@/routes';
import { store } from '@/routes/register';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Scissors, User, Phone, Lock, UserPlus } from 'lucide-vue-next';

const form = useForm({
    name: '',
    phone: '',
    password: '',
    password_confirmation: '',
});

const showErrors = ref(false);

const nameError = computed((): string | undefined => {
    if (!showErrors.value && !form.errors.name) return undefined;
    if (!form.name.trim()) return 'The name field is required.';
    if (form.name.length > 255) return 'The name may not be greater than 255 characters.';
    return form.errors.name || undefined;
});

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
    if (form.password.length < 8) return 'The password must be at least 8 characters.';
    return form.errors.password || undefined;
});

const passwordConfirmationError = computed((): string | undefined => {
    if (!showErrors.value && !form.errors.password_confirmation) return undefined;
    if (!form.password_confirmation) return 'The password confirmation field is required.';
    if (form.password !== form.password_confirmation) return 'The password confirmation does not match.';
    return form.errors.password_confirmation || undefined;
});

const validateForm = () => {
    showErrors.value = true;

    if (nameError.value || phoneError.value || passwordError.value || passwordConfirmationError.value) {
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
            form.reset('password', 'password_confirmation');
        },
    });
};
</script>

<template>
    <AuthBase
        title="Join Our Barbershop"
        description="Create your account to book appointments"
    >
        <Head title="Register" />

        <div class="space-y-6">
            <!-- Hero Section -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-900 via-blue-800 to-blue-900 p-6 text-white shadow-2xl">
                <div class="relative z-10 text-center">
                    <div class="mb-4 flex justify-center">
                        <div class="rounded-full bg-white/20 p-4 backdrop-blur-sm">
                            <Scissors class="h-10 w-10 text-white" />
                        </div>
                    </div>
                    <h1 class="text-2xl font-bold">Join Us Today!</h1>
                    <p class="text-blue-200">Create your account and start booking appointments</p>
                </div>
                <div class="absolute -right-16 -top-16 h-48 w-48 rounded-full bg-white/5 blur-3xl"></div>
                <div class="absolute -bottom-16 -left-16 h-48 w-48 rounded-full bg-white/5 blur-3xl"></div>
            </div>

            <!-- Registration Form -->
            <Card class="border-2 shadow-lg">
                <CardHeader class="bg-gradient-to-r from-muted/50 to-background">
                    <CardTitle class="flex items-center gap-2">
                        <UserPlus class="h-5 w-5 text-primary" />
                        Create Account
                    </CardTitle>
                    <CardDescription>
                        Enter your details below to create your account
                    </CardDescription>
                </CardHeader>
                <CardContent class="pt-6">
                    <form
                        @submit="handleSubmit"
                        class="flex flex-col gap-6"
                    >
                        <div class="grid gap-6">
                            <div class="grid gap-3">
                                <Label for="name" class="flex items-center gap-2 text-base font-semibold">
                                    <User class="h-4 w-4 text-primary" />
                                    Full Name
                                </Label>
                                <Input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    required
                                    autofocus
                                    :tabindex="1"
                                    autocomplete="name"
                                    name="name"
                                    placeholder="Enter your full name"
                                    class="h-11 border-2"
                                    :error="nameError"
                                />
                                <InputError :message="nameError" />
                            </div>

                            <div class="grid gap-3">
                                <Label for="phone" class="flex items-center gap-2 text-base font-semibold">
                                    <Phone class="h-4 w-4 text-primary" />
                                    Phone Number
                                </Label>
                                <Input
                                    id="phone"
                                    v-model="form.phone"
                                    type="tel"
                                    required
                                    :tabindex="2"
                                    autocomplete="tel"
                                    name="phone"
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
                                <Label for="password" class="flex items-center gap-2 text-base font-semibold">
                                    <Lock class="h-4 w-4 text-primary" />
                                    Password
                                </Label>
                                <Input
                                    id="password"
                                    v-model="form.password"
                                    type="password"
                                    required
                                    :tabindex="3"
                                    autocomplete="new-password"
                                    name="password"
                                    placeholder="Enter your password (min. 8 characters)"
                                    class="h-11 border-2"
                                    :error="passwordError"
                                />
                                <InputError :message="passwordError" />
                            </div>

                            <div class="grid gap-3">
                                <Label for="password_confirmation" class="flex items-center gap-2 text-base font-semibold">
                                    <Lock class="h-4 w-4 text-primary" />
                                    Confirm Password
                                </Label>
                                <Input
                                    id="password_confirmation"
                                    v-model="form.password_confirmation"
                                    type="password"
                                    required
                                    :tabindex="4"
                                    autocomplete="new-password"
                                    name="password_confirmation"
                                    placeholder="Confirm your password"
                                    class="h-11 border-2"
                                    :error="passwordConfirmationError"
                                />
                                <InputError :message="passwordConfirmationError" />
                            </div>

                            <Button
                                type="submit"
                                size="lg"
                                class="mt-2 w-full bg-gradient-to-r from-primary to-primary/90 hover:from-primary/90 hover:to-primary text-base font-semibold shadow-lg"
                                tabindex="5"
                                :disabled="form.processing"
                                data-test="register-user-button"
                            >
                                <Spinner v-if="form.processing" class="mr-2" />
                                <UserPlus v-else class="mr-2 h-5 w-5" />
                                Create account
                            </Button>
                        </div>

                        <div class="text-center text-sm text-muted-foreground">
                            Already have an account?
                            <TextLink
                                :href="login()"
                                class="font-semibold text-primary"
                                :tabindex="6"
                            >
                                Log in
                            </TextLink>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AuthBase>
</template>
