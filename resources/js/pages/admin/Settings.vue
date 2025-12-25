<script setup lang="ts">
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea/Textarea.vue';
import { Settings, Save, Footer, Sparkles } from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    footer: Record<string, string>;
    hero: Record<string, string>;
}>();

const activeTab = ref<'footer' | 'hero'>('footer');

const footerForm = useForm({
    group: 'footer',
    settings: {
        footer_tagline: props.footer.footer_tagline || '',
        footer_address: props.footer.footer_address || '',
        footer_phone: props.footer.footer_phone || '',
        footer_email: props.footer.footer_email || '',
        footer_facebook: props.footer.footer_facebook || '',
        footer_instagram: props.footer.footer_instagram || '',
        footer_twitter: props.footer.footer_twitter || '',
        footer_hours_monday_friday: props.footer.footer_hours_monday_friday || '',
        footer_hours_saturday: props.footer.footer_hours_saturday || '',
        footer_hours_sunday: props.footer.footer_hours_sunday || '',
        footer_copyright: props.footer.footer_copyright || '',
        footer_privacy_link: props.footer.footer_privacy_link || '',
        footer_terms_link: props.footer.footer_terms_link || '',
    },
});

const heroForm = useForm({
    group: 'hero',
    settings: {
        hero_heading: props.hero.hero_heading || '',
        hero_heading_highlight: props.hero.hero_heading_highlight || '',
        hero_description: props.hero.hero_description || '',
        hero_button_text: props.hero.hero_button_text || '',
        hero_button_link: props.hero.hero_button_link || '',
    },
});

const submitFooter = () => {
    footerForm.post('/admin/settings', {
        preserveScroll: true,
        onSuccess: () => {
            // Success handled by Inertia
        },
    });
};

const submitHero = () => {
    heroForm.post('/admin/settings', {
        preserveScroll: true,
        onSuccess: () => {
            // Success handled by Inertia
        },
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Settings" />

        <div class="space-y-6">
            <!-- Hero Section -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 p-8 text-white shadow-2xl">
                <div class="relative z-10">
                    <div class="mb-4 flex items-center gap-3">
                        <div class="rounded-full bg-white/20 p-3 backdrop-blur-sm">
                            <Settings class="h-8 w-8 text-white" />
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold">Settings</h1>
                            <p class="text-slate-300">Manage website content and configuration</p>
                        </div>
                    </div>
                </div>
                <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>
                <div class="absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>
            </div>

            <!-- Tabs -->
            <div class="flex gap-2 border-b">
                <button
                    @click="activeTab = 'footer'"
                    :class="[
                        'px-4 py-2 font-medium transition-colors',
                        activeTab === 'footer'
                            ? 'border-b-2 border-primary text-primary'
                            : 'text-muted-foreground hover:text-foreground'
                    ]"
                >
                    <Footer class="mr-2 inline h-4 w-4" />
                    Footer Settings
                </button>
                <button
                    @click="activeTab = 'hero'"
                    :class="[
                        'px-4 py-2 font-medium transition-colors',
                        activeTab === 'hero'
                            ? 'border-b-2 border-primary text-primary'
                            : 'text-muted-foreground hover:text-foreground'
                    ]"
                >
                    <Sparkles class="mr-2 inline h-4 w-4" />
                    Hero Settings
                </button>
            </div>

            <!-- Footer Settings -->
            <Card v-if="activeTab === 'footer'" class="border-2 shadow-lg">
                <CardHeader>
                    <CardTitle>Footer Settings</CardTitle>
                    <CardDescription>Manage footer content and contact information</CardDescription>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submitFooter" class="space-y-6">
                        <div class="grid gap-6 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="footer_tagline">Tagline</Label>
                                <Textarea
                                    id="footer_tagline"
                                    v-model="footerForm.settings.footer_tagline"
                                    placeholder="Footer tagline/description"
                                    rows="3"
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="footer_address">Address</Label>
                                <Input
                                    id="footer_address"
                                    v-model="footerForm.settings.footer_address"
                                    placeholder="Business address"
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="footer_phone">Phone</Label>
                                <Input
                                    id="footer_phone"
                                    v-model="footerForm.settings.footer_phone"
                                    placeholder="Contact phone"
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="footer_email">Email</Label>
                                <Input
                                    id="footer_email"
                                    v-model="footerForm.settings.footer_email"
                                    type="email"
                                    placeholder="Contact email"
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="footer_facebook">Facebook URL</Label>
                                <Input
                                    id="footer_facebook"
                                    v-model="footerForm.settings.footer_facebook"
                                    placeholder="https://facebook.com/..."
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="footer_instagram">Instagram URL</Label>
                                <Input
                                    id="footer_instagram"
                                    v-model="footerForm.settings.footer_instagram"
                                    placeholder="https://instagram.com/..."
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="footer_twitter">Twitter URL</Label>
                                <Input
                                    id="footer_twitter"
                                    v-model="footerForm.settings.footer_twitter"
                                    placeholder="https://twitter.com/..."
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="footer_copyright">Copyright Text</Label>
                                <Input
                                    id="footer_copyright"
                                    v-model="footerForm.settings.footer_copyright"
                                    placeholder="© 2025 Barbar's Den..."
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="footer_hours_monday_friday">Monday - Friday Hours</Label>
                                <Input
                                    id="footer_hours_monday_friday"
                                    v-model="footerForm.settings.footer_hours_monday_friday"
                                    placeholder="9:00 AM - 7:00 PM"
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="footer_hours_saturday">Saturday Hours</Label>
                                <Input
                                    id="footer_hours_saturday"
                                    v-model="footerForm.settings.footer_hours_saturday"
                                    placeholder="8:00 AM - 6:00 PM"
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="footer_hours_sunday">Sunday Hours</Label>
                                <Input
                                    id="footer_hours_sunday"
                                    v-model="footerForm.settings.footer_hours_sunday"
                                    placeholder="10:00 AM - 4:00 PM"
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="footer_privacy_link">Privacy Policy Link</Label>
                                <Input
                                    id="footer_privacy_link"
                                    v-model="footerForm.settings.footer_privacy_link"
                                    placeholder="/privacy"
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="footer_terms_link">Terms of Service Link</Label>
                                <Input
                                    id="footer_terms_link"
                                    v-model="footerForm.settings.footer_terms_link"
                                    placeholder="/terms"
                                />
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <Button type="submit" :disabled="footerForm.processing">
                                <Save class="mr-2 h-4 w-4" />
                                {{ footerForm.processing ? 'Saving...' : 'Save Footer Settings' }}
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>

            <!-- Hero Settings -->
            <Card v-if="activeTab === 'hero'" class="border-2 shadow-lg">
                <CardHeader>
                    <CardTitle>Hero Section Settings</CardTitle>
                    <CardDescription>Manage hero section content</CardDescription>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submitHero" class="space-y-6">
                        <div class="grid gap-6 md:grid-cols-2">
                            <div class="space-y-2">
                                <Label for="hero_heading">Heading</Label>
                                <Input
                                    id="hero_heading"
                                    v-model="heroForm.settings.hero_heading"
                                    placeholder="Modern Cuts."
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="hero_heading_highlight">Heading Highlight</Label>
                                <Input
                                    id="hero_heading_highlight"
                                    v-model="heroForm.settings.hero_heading_highlight"
                                    placeholder="Classic Style."
                                />
                            </div>
                            <div class="space-y-2 md:col-span-2">
                                <Label for="hero_description">Description</Label>
                                <Textarea
                                    id="hero_description"
                                    v-model="heroForm.settings.hero_description"
                                    placeholder="Premium barber experience..."
                                    rows="3"
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="hero_button_text">Button Text</Label>
                                <Input
                                    id="hero_button_text"
                                    v-model="heroForm.settings.hero_button_text"
                                    placeholder="Book Appointment"
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="hero_button_link">Button Link</Label>
                                <Input
                                    id="hero_button_link"
                                    v-model="heroForm.settings.hero_button_link"
                                    placeholder="#contact"
                                />
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <Button type="submit" :disabled="heroForm.processing">
                                <Save class="mr-2 h-4 w-4" />
                                {{ heroForm.processing ? 'Saving...' : 'Save Hero Settings' }}
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>

