import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, CalendarPlus, Clock3, Stethoscope } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatusBadge } from '@/components/clinic/status-badge';
import { Button } from '@/components/ui/button';
import type { ClinicAppointmentShowProps } from '@/types/clinic';
import clinicRoutes from '@/routes/clinic';

export default function AppointmentShow({ appointment }: ClinicAppointmentShowProps) {
    return (
        <>
            <Head title={appointment.reference} />
            <div className="grid gap-6">
                <PageHeader
                    title={appointment.reference}
                    description={`${appointment.patientName} · ${appointment.scheduledAt}`}
                    actions={<Button asChild variant="outline"><Link href={clinicRoutes.appointments()}><ArrowLeft className="size-4" />Retour</Link></Button>}
                />
                <Panel title="Détails du rendez-vous" contentClassName="space-y-3">
                    <p><strong>Patient :</strong> {appointment.patientName}</p>
                    <p><strong>Médecin :</strong> {appointment.doctorName}</p>
                    <p><strong>Spécialité :</strong> {appointment.specialty}</p>
                    <p><strong>Créneau :</strong> {appointment.scheduledAt}</p>
                    <p><strong>Motif :</strong> {appointment.reason ?? '—'}</p>
                    <StatusBadge label={appointment.status} />
                </Panel>
            </div>
        </>
    );
}
