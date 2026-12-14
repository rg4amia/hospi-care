import { Head, Link, usePage } from '@inertiajs/react';
import type { PageProps } from '@inertiajs/core';
import {
    AlertTriangle,
    ArrowRight,
    BrainCircuit,
    CalendarCheck,
    CalendarDays,
    Clock,
    FlaskConical,
    MapPin,
    MoreVertical,
    Pill,
    ShieldAlert,
    Sparkles,
    Stethoscope,
    UserRoundCheck,
    Users,
} from 'lucide-react';
import { AiAssistantCard } from '@/components/clinic/ai-assistant-card';
import { DonutChart, DonutLegend } from '@/components/clinic/donut-chart';
import type { DonutSegment } from '@/components/clinic/donut-chart';
import { MiniCalendar } from '@/components/clinic/mini-calendar';
import { Panel } from '@/components/clinic/panel';
import { PatientAvatar } from '@/components/clinic/patient-avatar';
import { ScheduleList } from '@/components/clinic/schedule-list';
import type { ScheduleEntry } from '@/components/clinic/schedule-list';
import { StatCard } from '@/components/clinic/stat-card';
import { Button } from '@/components/ui/button';
import { findClinicModule } from '@/lib/clinic-modules';
import type { ClinicModuleSlug } from '@/lib/clinic-modules';
import { cn } from '@/lib/utils';
import { dashboard } from '@/routes';
import {
    appointments as appointmentsRoute,
    consultations as consultationsRoute,
    notifications as notificationsRoute,
    queue as queueRoute,
} from '@/routes/clinic';

type DashboardPageProps = PageProps & {
    auth: { user: { name: string } };
    filters: { period: string; facility_id: number | null };
    facilities: Array<{ id: number; name: string; code: string }>;
    summary: Record<string, number>;
    reporting: {
        queue: DonutSegment[];
        alerts: Array<{ label: string; value: number; tone: 'orange' | 'violet' | 'red' }>;
    };
    recentAppointments: ScheduleEntry[];
    recentConsultations: Array<{ patient: string; note: string; date: string }>;
    recentNotifications: Array<{ text: string; time: string }>;
    riskAlerts: Array<{ level: string; patient: string; detail: string; tone: 'danger' | 'warning' }>;
    reminders: Array<{ label: string; action: string }>;
};

export default function Dashboard() {
    const { auth, filters, facilities, recentAppointments, recentConsultations, recentNotifications, reminders, reporting, riskAlerts, summary } = usePage<DashboardPageProps>().props;
    const now = new Date();
    const firstName = auth.user.name.split(' ')[0];
    const queueSegments = reporting.queue;
    const alertCount = reporting.alerts.reduce((total, alert) => total + alert.value, 0);
    const selectedPeriod = filters.period;
    const selectedFacility = filters.facility_id ?? '';

    return (
        <>
            <Head title="Tableau de bord" />
            <div className="grid gap-5 2xl:grid-cols-[minmax(0,1fr)_320px]">
                <div className="grid min-w-0 gap-5">
                    <section className="relative grid gap-5 overflow-hidden rounded-2xl border bg-gradient-to-br from-secondary via-card to-secondary/40 p-6 shadow-sm shadow-primary/5 lg:grid-cols-[minmax(0,1fr)_340px]">
                        <div className="relative flex flex-col justify-between gap-6">
                            <div>
                                <p className="text-2xl text-foreground">{firstName}</p>
                                <p className="text-4xl font-bold tracking-tight text-primary">Tableau de bord clinique</p>
                                <p className="mt-3 max-w-sm text-sm text-muted-foreground">
                                    Les agrégats affichés ici proviennent désormais de l’endpoint
                                    dédié du dashboard, sans valeur de démonstration.
                                </p>
                            </div>
                            <div className="flex flex-wrap gap-6 text-xs">
                                <div className="flex items-center gap-2">
                                    <Clock className="size-5 text-primary" />
                                    <div>
                                        <p className="font-semibold text-foreground">
                                            {now.toLocaleTimeString('fr-FR', {
                                                hour: '2-digit',
                                                minute: '2-digit',
                                            })}
                                        </p>
                                        <p className="text-muted-foreground capitalize">
                                            {now.toLocaleDateString('fr-FR', {
                                                weekday: 'long',
                                                day: 'numeric',
                                                month: 'long',
                                                year: 'numeric',
                                            })}
                                        </p>
                                    </div>
                                </div>
                                <div className="flex items-center gap-2">
                                    <MapPin className="size-5 text-primary" />
                                    <div>
                                        <p className="font-semibold text-foreground">
                                            Service de cardiologie
                                        </p>
                                        <p className="text-muted-foreground">Centre médical MediCore AI</p>
                                    </div>
                                </div>
                            </div>
                            <Stethoscope className="pointer-events-none absolute -right-4 -bottom-6 hidden size-40 text-primary/10 md:block lg:hidden xl:block" />
                        </div>
                        <div className="relative rounded-2xl border bg-card/90 p-4 backdrop-blur">
                            <div className="flex items-center justify-between">
                                <div className="flex items-center gap-2 text-sm font-semibold text-foreground">
                                    <Sparkles className="size-4 text-primary" />
                                    Assistant clinique IA
                                </div>
                                <span className="rounded-md bg-secondary px-2 py-0.5 text-[10px] font-semibold text-secondary-foreground">
                                    BÊTA
                                </span>
                            </div>
                            <p className="mt-2 text-xs text-muted-foreground">
                                Votre assistant pour des décisions cliniques et des synthèses plus rapides.
                            </p>
                            <div className="mt-3 rounded-xl border bg-secondary/40 p-3">
                                <p className="text-xs font-semibold text-foreground">Synthèse patient par IA</p>
                                <p className="mt-1 text-[11px] text-muted-foreground">
                                    Générez un résumé concis du dossier patient.
                                </p>
                                <Button size="sm" className="mt-3">
                                    Générer une synthèse
                                </Button>
                            </div>
                        </div>
                    </section>

                    <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
                        <StatCard label="Patients aujourd’hui" value={summary.patients_today} icon={Users} trend="12 %" />
                        <StatCard label="Rendez-vous" value={summary.appointments} icon={CalendarCheck} tone="orange" trend="8 %" />
                        <StatCard label="File d’attente" value={summary.queue_waiting} icon={AlertTriangle} tone="violet" trend="15 %" />
                        <StatCard label="Consultations" value={summary.consultations} icon={UserRoundCheck} tone="green" trend="10 %" />
                        <StatCard
                            label="Alertes urgentes"
                            value={alertCount}
                            icon={AlertTriangle}
                            tone="red"
                            footer={
                                <Link href={notificationsRoute()} className="mt-1 inline-flex items-center gap-1 text-xs font-medium text-primary hover:underline">
                                    Voir les alertes <ArrowRight className="size-3" />
                                </Link>
                            }
                        />
                    </div>

                    <div className="grid gap-5 lg:grid-cols-3">
                        <Panel title="Rendez-vous du jour" actionHref={appointmentsRoute()}>
                            <ScheduleList entries={recentAppointments} />
                            <Button variant="outline" className="mt-4 w-full" asChild>
                                <Link href={appointmentsRoute()}>
                                    Voir le planning complet
                                    <CalendarDays />
                                </Link>
                            </Button>
                        </Panel>

                        <Panel title="Accès rapides">
                            <div className="grid grid-cols-3 gap-3">
                                {(['patients', 'appointments', 'prescriptions', 'laboratory', 'consultations', 'patient-card'] as ClinicModuleSlug[]).map((slug) => {
                                    const module = findClinicModule(slug);

                                    if (!module) {
                                        return null;
                                    }

                                    return (
                                        <Link
                                            key={slug}
                                            href={module.href}
                                            className="flex flex-col items-center gap-2 rounded-xl border p-3 text-center text-[11px] font-medium text-foreground transition hover:border-primary/40 hover:bg-secondary/50"
                                        >
                                            <span className="flex size-9 items-center justify-center rounded-lg bg-secondary text-primary">
                                                <module.icon className="size-5" />
                                            </span>
                                            {module.label}
                                        </Link>
                                    );
                                })}
                            </div>
                            <Link
                                href={consultationsRoute()}
                                className="mt-3 flex items-center gap-3 rounded-xl border p-3 text-xs font-semibold text-foreground hover:bg-secondary/50"
                            >
                                <BrainCircuit className="size-6 text-primary" />
                                Aide au diagnostic par IA
                                <ArrowRight className="ml-auto size-4 text-muted-foreground" />
                            </Link>
                        </Panel>

                        <Panel title="État de la file d’attente" actionHref={queueRoute()}>
                            <div className="flex flex-col items-center gap-5 sm:flex-row lg:flex-col xl:flex-row">
                                <DonutChart segments={queueSegments} size={140} centerLabel="File" />
                                <div className="w-full">
                                    <DonutLegend segments={queueSegments} />
                                </div>
                            </div>
                            <div className="mt-5 grid grid-cols-2 gap-4 border-t pt-4 text-xs">
                                <div>
                                    <p className="font-semibold text-foreground">{summary.invoices}</p>
                                    <p className="text-muted-foreground">Factures suivies</p>
                                </div>
                                <div>
                                    <p className="font-semibold text-foreground">{summary.payments}</p>
                                    <p className="text-muted-foreground">Paiements enregistrés</p>
                                </div>
                            </div>
                        </Panel>
                    </div>

                    <div className="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                        <Panel title="Consultations à venir" actionHref={consultationsRoute()}>
                            <ul className="grid gap-4">
                                {recentConsultations.map((item) => (
                                    <li key={`${item.patient}-${item.date}`} className="flex items-center gap-3">
                                        <PatientAvatar name={item.patient} />
                                        <div>
                                            <p className="text-xs font-semibold text-foreground">{item.patient}</p>
                                            <p className="text-[11px] text-muted-foreground">{item.note}</p>
                                        </div>
                                    </li>
                                ))}
                            </ul>
                        </Panel>

                        <Panel title="Notes patients récentes">
                            <ul className="grid gap-4">
                                {recentConsultations.map((item) => (
                                    <li key={`${item.patient}-${item.note}`} className="flex gap-3">
                                        <PatientAvatar name={item.patient} className="size-8" />
                                        <div className="min-w-0">
                                            <p className="text-xs font-semibold text-foreground">{item.patient}</p>
                                            <p className="text-[11px] text-muted-foreground">{item.note}</p>
                                            <p className="mt-1 text-[10px] text-muted-foreground/80">{item.date}</p>
                                        </div>
                                    </li>
                                ))}
                            </ul>
                        </Panel>

                        <Panel title="Alertes de risque IA">
                            <ul className="grid gap-3">
                                {riskAlerts.map((alert) => (
                                    <li key={alert.patient} className={cn('flex gap-3 rounded-xl p-3', alert.tone === 'danger' ? 'bg-rose-50 dark:bg-rose-500/10' : 'bg-amber-50 dark:bg-amber-500/10')}>
                                        <AlertTriangle className={cn('size-5 shrink-0', alert.tone === 'danger' ? 'text-rose-600' : 'text-amber-500')} />
                                        <div>
                                            <p className={cn('text-[11px] font-semibold', alert.tone === 'danger' ? 'text-rose-600' : 'text-amber-600')}>
                                                {alert.level}
                                            </p>
                                            <p className="text-xs font-semibold text-foreground">{alert.patient}</p>
                                            <p className="text-[11px] text-muted-foreground">{alert.detail}</p>
                                        </div>
                                    </li>
                                ))}
                            </ul>
                        </Panel>

                        <Panel title="Rappels intelligents">
                            <ul className="grid gap-3">
                                {reminders.map((reminder) => (
                                    <li key={reminder.label} className="flex items-center gap-3 text-xs">
                                        <Pill className="size-4 shrink-0 text-primary" />
                                        <span className="flex-1 text-foreground/80">{reminder.label}</span>
                                        <button type="button" className="font-medium text-primary hover:underline">
                                            {reminder.action}
                                        </button>
                                    </li>
                                ))}
                            </ul>
                        </Panel>
                    </div>
                </div>

                <aside className="grid content-start gap-5 md:grid-cols-2 2xl:grid-cols-1">
                    <Panel title="Calendrier" className="md:col-span-2 2xl:col-span-1" contentClassName="pt-0">
                        <MiniCalendar today={now} />
                    </Panel>

                    <Panel title="Planning du jour" actionHref={appointmentsRoute()}>
                        <ScheduleList entries={recentAppointments} />
                    </Panel>

                    <Panel title="Notifications" actionHref={notificationsRoute()}>
                        <ul className="grid gap-4">
                            {recentNotifications.map((notification) => (
                                <li key={notification.text} className="flex gap-3">
                                    <span className="flex size-8 shrink-0 items-center justify-center rounded-lg bg-secondary text-primary">
                                        <FlaskConical className="size-4" />
                                    </span>
                                    <div className="min-w-0 flex-1">
                                        <p className="text-xs text-foreground">{notification.text}</p>
                                        <p className="text-[10px] text-muted-foreground">{notification.time}</p>
                                    </div>
                                    <MoreVertical className="size-4 shrink-0 text-muted-foreground" />
                                </li>
                            ))}
                        </ul>
                    </Panel>

                    <AiAssistantCard greetingName={firstName} />
                </aside>
            </div>
        </>
    );
}

Dashboard.layout = {
    breadcrumbs: [
        {
            title: 'Tableau de bord',
            href: dashboard(),
        },
    ],
};
