<script setup lang="ts">
import { Head, Form } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Toaster } from '@/components/ui/sonner';
import { projectSave } from '@/routes';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import type { Project } from '@/types';

type Props = {
    projects: Project[];
};

const name = 'NightShift';
const open = ref(false);

defineProps<Props>();

function handleOpenChange(value: boolean) {
    open.value = value;
}
</script>

<template>
    <Head title="Night Shift" />

    <div class="min-h-svh bg-[radial-gradient(circle_at_top,_rgba(2,132,199,0.16),_transparent_42%),linear-gradient(180deg,_rgba(255,255,255,1)_0%,_rgba(248,250,252,1)_100%)] p-6 md:p-10">
        <div class="mx-auto flex w-full max-w-6xl flex-col gap-8">
            <div class="flex flex-col gap-6 rounded-3xl border bg-background/90 p-6 shadow-sm backdrop-blur md:flex-row md:items-end md:justify-between md:p-8">
                <div class="max-w-2xl space-y-3">
                    <Badge variant="secondary" class="w-fit">Night shift demo</Badge>
                    <h1 class="text-3xl font-semibold tracking-tight md:text-5xl">
                        {{ name }} project board
                    </h1>
                    <p class="max-w-xl text-sm text-muted-foreground md:text-base">
                        Submit a project brief, then see it instantly appear below as a polished card.
                        This keeps the flow close to a real-world intake dashboard.
                    </p>
                </div>

                <Dialog :open="open" @update:open="handleOpenChange">
                    <DialogTrigger as-child>
                        <Button class="md:self-start">Hire Me</Button>
                    </DialogTrigger>
                    <DialogContent>
                        <DialogHeader>
                            <DialogTitle>Hire for the night shift</DialogTitle>
                            <DialogDescription>
                                Capture the brief, contact details, and your offer.
                            </DialogDescription>
                        </DialogHeader>
                        <div class="space-y-4">
                            <p class="text-sm text-muted-foreground">
                                Submit the details and the project will be added to the demo board.
                            </p>

                            <Form
                                v-bind="projectSave.form()"
                                v-slot="{ errors, processing }"
                                class="space-y-4"
                            >
                                <div class="space-y-2 text-left">
                                    <Label for="project_description">Project Description</Label>
                                    <Input
                                        id="project_description"
                                        name="project_description"
                                        placeholder="Describe your project"
                                    />
                                    <InputError :message="errors.project_description" />
                                </div>

                                <div class="space-y-2 text-left">
                                    <Label for="contact_information">Contact Information</Label>
                                    <Input
                                        id="contact_information"
                                        name="contact_information"
                                        placeholder="Your email or phone"
                                    />
                                    <InputError :message="errors.contact_information" />
                                </div>

                                <div class="space-y-2 text-left">
                                    <Label for="offer">Offer</Label>
                                    <Input id="offer" name="offer" placeholder="Your offer" />
                                    <InputError :message="errors.offer" />
                                </div>

                                <Button type="submit" :disabled="processing" class="w-full">
                                    {{ processing ? 'Submitting...' : 'Submit project' }}
                                </Button>
                            </Form>
                        </div>
                    </DialogContent>
                </Dialog>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                <Card
                    v-for="project in projects"
                    :key="project.id"
                    class="overflow-hidden border-border/60 bg-background/90 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg"
                >
                    <CardHeader class="space-y-4">
                        <CardTitle class="text-lg">
                            {{ project.projectDescription }}
                        </CardTitle>

                        <!-- <CardDescription>
                            Submitted by
                        </CardDescription> -->

                        <div class="flex items-center justify-between gap-3 rounded-xl border border-border/60 bg-muted/30 px-3 py-2">
                            <p class="truncate text-sm font-medium text-foreground/90">
                                {{ project.contactInformation }}
                            </p>
                            <Badge variant="outline" class="shrink-0">{{ project.offer }}</Badge>
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <div class="inline-flex w-fit items-center gap-2 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-xs font-medium text-emerald-700 dark:text-emerald-300">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                <span>Direct contact ready</span>
                            </div>

                            <Button
                                as-child
                                size="sm"
                                variant="secondary"
                                class="rounded-full border border-border/60 bg-background/90 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                            >
                                <a
                                    :href="project.contactHref"
                                    :aria-label="`Contact ${project.contactInformation}`"
                                >
                                    Reply via {{ project.contactLabel }}
                                </a>
                            </Button>
                        </div>
                    </CardHeader>

                    <CardContent>
                        <p class="text-sm leading-6 text-muted-foreground">
                            A concise project brief gives the team enough context to scope the request
                            and move quickly. Reach out directly when the fit looks right.
                        </p>
                    </CardContent>

                    <CardFooter class="justify-between gap-3 border-t pt-4">
                        <span class="text-xs text-muted-foreground">
                            {{ project.createdAt ? new Date(project.createdAt).toLocaleString() : 'Recently submitted' }}
                        </span>
                        <Badge variant="secondary">Open to hire</Badge>
                    </CardFooter>
                </Card>
            </div>

            <Card v-if="projects.length === 0" class="border-dashed bg-background/70">
                <CardContent class="py-10 text-center">
                    <p class="text-sm text-muted-foreground">
                        No projects have been submitted yet. Use Hire Me to add the first one.
                    </p>
                </CardContent>
            </Card>
        </div>

        <Toaster />
    </div>
</template>

<style scoped></style>
