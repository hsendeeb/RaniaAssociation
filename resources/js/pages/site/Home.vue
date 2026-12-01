<script setup lang="ts">
import Container from '@/components/site/Container.vue';
import CourseCard from '@/components/site/CourseCard.vue';
import EmptyState from '@/components/site/EmptyState.vue';
import InstructorCard from '@/components/site/InstructorCard.vue';
import SectionHeading from '@/components/site/SectionHeading.vue';
import SiteLayout from '@/layouts/site/SiteLayout.vue';
import type { Category, Course, Instructor } from '@/types/site';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, BookOpen, Layers, ShieldCheck, Sparkles, UserCog, Users } from 'lucide-vue-next';

defineOptions({ layout: SiteLayout });

const props = defineProps<{
    featuredCourses: Course[];
    latestCourses: Course[];
    categories: Category[];
    instructors: Instructor[];
    stats: { courses: number; lessons: number; students: number; instructors: number };
}>();

const statCards = [
    { label: 'دورة منشورة', value: props.stats.courses, icon: BookOpen },
    { label: 'درس تعليمي', value: props.stats.lessons, icon: Layers },
    { label: 'طالب مسجّل', value: props.stats.students, icon: Users },
    { label: 'مدرّب خبير', value: props.stats.instructors, icon: UserCog },
];
</script>

<template>
    <Head title="الرئيسية" />

    <!-- Hero -->
    <section class="relative isolate overflow-hidden bg-brand-950">
        <img
            src="/images/hero-bg.jpg"
            alt=""
            aria-hidden="true"
            class="absolute inset-0 -z-20 h-full w-full object-cover object-center"
            fetchpriority="high"
            decoding="async"
        />
        <!-- Light tint everywhere, with a deeper fade at the bottom to keep the copy readable. -->
        <div class="absolute inset-0 -z-10 bg-black/25"></div>
        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-black/90 via-black/55 to-black/15"></div>

        <Container class="relative flex min-h-[34rem] items-end pb-14 pt-24 sm:min-h-[38rem] sm:pb-16 lg:min-h-[42rem] lg:pb-20">
            <div class="max-w-3xl animate-fade-up">
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-3.5 py-1.5 text-sm font-medium text-white backdrop-blur-sm"
                >
                    <Sparkles class="size-4 text-gold-300" />
                    منصة تعليمية تابعة لجمعية رانيا
                </span>
                <h1
                    class="mt-6 text-balance text-4xl font-extrabold leading-tight tracking-tight text-white drop-shadow-[0_2px_16px_rgba(0,0,0,0.45)] sm:text-5xl lg:text-6xl"
                >
                    نتعلّم، نُبدع، <span class="text-brand-300">ونبني المستقبل</span>
                </h1>
                <p class="mt-6 max-w-xl text-base leading-relaxed text-white/80 sm:text-lg">
                    برامج ودورات تدريبية معتمدة بإشراف نخبة من المدربين، مصمّمة لتنمية المهارات وبناء المعرفة وخدمة المجتمع.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <Link
                        :href="route('courses.index')"
                        class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-brand-800 shadow-lg shadow-black/20 transition hover:bg-sand-100"
                    >
                        تصفّح الدورات
                        <ArrowLeft class="size-4" />
                    </Link>
                    <Link
                        :href="route('about')"
                        class="inline-flex items-center rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/20"
                    >
                        تعرّف علينا
                    </Link>
                </div>

                <div class="mt-6 inline-flex items-center gap-2.5 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-xs font-medium text-white/90 backdrop-blur-sm">
                    <ShieldCheck class="size-4 text-gold-300" />
                    شهادات معتمدة من جمعية رانيا
                </div>
            </div>
        </Container>
    </section>

    <!-- Stats -->
    <section class="border-y border-border bg-card">
        <Container class="grid grid-cols-2 gap-6 py-10 md:grid-cols-4">
            <div v-for="stat in statCards" :key="stat.label" class="flex items-center gap-4">
                <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                    <component :is="stat.icon" class="size-6" />
                </span>
                <div>
                    <p class="text-2xl font-extrabold text-foreground">{{ stat.value }}</p>
                    <p class="text-sm text-muted-foreground">{{ stat.label }}</p>
                </div>
            </div>
        </Container>
    </section>

    <!-- Categories -->
    <section v-if="props.categories.length" class="py-16 sm:py-20">
        <Container>
            <SectionHeading eyebrow="التصنيفات" title="استكشف مجالات التعلّم" description="اختر المجال الذي يناسب اهتمامك وابدأ رحلتك التعليمية." />
            <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                <Link
                    v-for="category in props.categories"
                    :key="category.id"
                    :href="route('courses.index', { category: category.slug })"
                    class="group rounded-2xl border border-border bg-card p-5 transition duration-300 hover:-translate-y-1 hover:border-brand-300 hover:shadow-lg"
                >
                    <span
                        class="flex size-11 items-center justify-center rounded-xl bg-brand-50 text-brand-700 transition group-hover:bg-brand-600 group-hover:text-white"
                    >
                        <Layers class="size-5" />
                    </span>
                    <h3 class="mt-4 font-bold text-foreground">{{ category.name }}</h3>
                    <p class="mt-1 text-sm text-muted-foreground">{{ category.courses_count ?? 0 }} دورة</p>
                </Link>
            </div>
        </Container>
    </section>

    <!-- Featured courses -->
    <section class="bg-sand-50 py-16 dark:bg-card/40 sm:py-20">
        <Container>
            <div class="flex flex-wrap items-end justify-between gap-4">
                <SectionHeading eyebrow="مميّزة" title="دورات مختارة لك" />
                <Link
                    :href="route('courses.index')"
                    class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700 hover:text-brand-800"
                >
                    كل الدورات
                    <ArrowLeft class="size-4" />
                </Link>
            </div>

            <div v-if="props.featuredCourses.length" class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <CourseCard v-for="course in props.featuredCourses" :key="course.id" :course="course" />
            </div>
            <EmptyState v-else class="mt-10" title="لا توجد دورات بعد" description="سيتم عرض الدورات المميّزة هنا بعد نشرها." />
        </Container>
    </section>

    <!-- Instructors -->
    <section v-if="props.instructors.length" class="py-16 sm:py-20">
        <Container>
            <div class="flex flex-wrap items-end justify-between gap-4">
                <SectionHeading eyebrow="فريقنا" title="نخبة من المدربين" description="خبراء متخصصون يشاركون معرفتهم وخبراتهم معك." />
                <Link
                    :href="route('instructors.index')"
                    class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700 hover:text-brand-800"
                >
                    كل المدربين
                    <ArrowLeft class="size-4" />
                </Link>
            </div>
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <InstructorCard v-for="instructor in props.instructors" :key="instructor.id" :instructor="instructor" />
            </div>
        </Container>
    </section>

    <!-- Latest courses -->
    <section class="bg-sand-50 py-16 dark:bg-card/40 sm:py-20">
        <Container>
            <SectionHeading eyebrow="جديدنا" title="أحدث الدورات" />
            <div v-if="props.latestCourses.length" class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <CourseCard v-for="course in props.latestCourses" :key="course.id" :course="course" />
            </div>
            <EmptyState v-else class="mt-10" title="لا توجد دورات بعد" description="تابعنا قريبًا لإطلاق أول البرامج التدريبية." />
        </Container>
    </section>

    <!-- CTA -->
    <section class="py-16 sm:py-20">
        <Container>
            <div class="overflow-hidden rounded-3xl bg-gradient-to-br from-brand-700 via-brand-800 to-brand-900 px-6 py-12 text-center sm:px-16">
                <h2 class="text-balance text-3xl font-extrabold text-white sm:text-4xl">ابدأ رحلتك التعليمية اليوم</h2>
                <p class="mx-auto mt-4 max-w-xl text-base leading-relaxed text-white/75">
                    انضم إلى مجتمع جمعية رانيا التعليمي وطوّر مهاراتك مع نخبة من المدربين.
                </p>
                <Link
                    :href="route('courses.index')"
                    class="mt-8 inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3 text-sm font-bold text-brand-800 shadow-sm transition hover:bg-sand-100"
                >
                    تصفّح الدورات الآن
                    <ArrowLeft class="size-4" />
                </Link>
            </div>
        </Container>
    </section>
</template>
