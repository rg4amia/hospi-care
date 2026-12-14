import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, CalendarPlus } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { Button } from '@/components/ui/button';
import type { ClinicAppointmentShowProps } from '@/types/clinic';
import clinicRoutes from '@/routes/clinic';

export default function AppointmentEdit({ appointment }: ClinicAppointmentShowProps) {
    return (
        <>
            <Head title={`Modifier ${appointment.reference}`} />
            <div className="grid gap-6">
                <PageHeader
                    title={`Modifier ${appointment.reference}`}
                    description="Reprogrammez ou modifiez le rendez-vous."
                    actions={<Button asChild variant="outline"><Link href={clinicRoutes.appointments()}><ArrowLeft className="size-4" />Retour</Link></Button>}
                />
                <Panel title="Rendez-vous" contentClassName="space-y-3">
                    <p>{appointment.patientName}</p>
                    <Button><CalendarPlus className="size-4" />Enregistrer</Button>
                </Panel>
            </div>
        </>
    );
}
