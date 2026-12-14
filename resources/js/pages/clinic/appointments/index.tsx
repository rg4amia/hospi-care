import { Head, Link } from '@inertiajs/react';
import { CalendarPlus, CalendarRange } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatCard } from '@/components/clinic/stat-card';
import { StatusBadge } from '@/components/clinic/status-badge';
import { Button } from '@/components/ui/button';
import type { ClinicAppointmentsIndexProps } from '@/types/clinic';
import clinicRoutes from '@/routes/clinic';

export default function AppointmentsIndex({ appointments, stats }: ClinicAppointmentsIndexProps) {
    const appointmentItems = appointments.data;
    return (
        <>
            <Head title="Rendez-vous" />
            <div className="grid gap-6">
                <PageHeader
                    title="Rendez-vous"
                    description="Suivez les créneaux, confirmations et consultations à venir."
                    actions={
                        <Button asChild>
                            <Link href={clinicRoutes.appointments()}>
                                <CalendarPlus className="size-4" />
                                Nouveau rendez-vous
                            </Link>
                        </Button>
                    }
                />

                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Total" value={stats.total} icon={CalendarRange} />
                    <StatCard label="Confirmés" value={stats.confirmed} icon={CalendarRange} tone="green" />
                    <StatCard label="En attente" value={stats.pending} icon={CalendarRange} tone="orange" />
                    <StatCard label="Terminés" value={stats.completed} icon={CalendarRange} tone="violet" />
                </div>

                <Panel title="Planning" contentClassName="overflow-x-auto">
                    <table className="w-full text-sm">
                        <thead>
                            <tr className="border-b text-left text-xs uppercase tracking-wide text-muted-foreground">
                                <th className="px-3 py-3">Référence</th><th className="px-3 py-3">Patient</th><th className="px-3 py-3">Médecin</th><th className="px-3 py-3">Spécialité</th><th className="px-3 py-3">Créneau</th><th className="px-3 py-3">Statut</th>
                            </tr>
                        </thead>
                        <tbody>{appointmentItems.map((item) => (<tr key={item.id} className="border-b last:border-b-0"><td className="px-3 py-4 font-medium text-foreground">{item.reference}</td><td className="px-3 py-4 text-muted-foreground">{item.patientName}</td><td className="px-3 py-4 text-muted-foreground">{item.doctorName}</td><td className="px-3 py-4 text-muted-foreground">{item.specialty}</td><td className="px-3 py-4 text-muted-foreground">{item.scheduledAt}</td><td className="px-3 py-4"><StatusBadge label={item.status} /></td></tr>))}</tbody>
                    </table>
                </Panel>
            </div>
        </>
    );
}
