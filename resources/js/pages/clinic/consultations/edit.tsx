import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, FileText } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { Button } from '@/components/ui/button';
import type { ClinicConsultationShowProps } from '@/types/clinic';
import clinicRoutes from '@/routes/clinic';

export default function ConsultationEdit({ consultation }: ClinicConsultationShowProps) {
    return (
        <>
            <Head title={`Modifier ${consultation.reference}`} />
            <div className="grid gap-6">
                <PageHeader
                    title={`Modifier ${consultation.reference}`}
                    description="Mettez à jour les informations de la consultation."
                    actions={<Button asChild variant="outline"><Link href={clinicRoutes.consultations()}><ArrowLeft className="size-4" />Retour</Link></Button>}
                />
                <Panel title="Consultation" contentClassName="space-y-3">
                    <p>{consultation.patientName}</p>
                    <Button><FileText className="size-4" />Enregistrer</Button>
                </Panel>
            </div>
        </>
    );
}
