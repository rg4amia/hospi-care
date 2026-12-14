import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, CalendarPlus } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { Button } from '@/components/ui/button';
import clinicRoutes from '@/routes/clinic';

export default function AppointmentCreate() {
    return (
        <>
            <Head title="Nouveau rendez-vous" />
            <div className="grid gap-6">
                <PageHeader
                    title="Nouveau rendez-vous"
                    description="Planifiez un nouveau créneau pour un patient."
                    actions={<Button asChild variant="outline"><Link href={clinicRoutes.appointments()}><ArrowLeft className="size-4" />Retour</Link></Button>}
                />
                <Panel title="Étapes de planification" contentClassName="space-y-3">
                    <p>Service → Médecin → Date et créneau → Confirmation</p>
                    <Button><CalendarPlus className="size-4" />Continuer</Button>
                </Panel>
            </div>
        </>
    );
}
