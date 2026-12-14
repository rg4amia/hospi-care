import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, FileText } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatusBadge } from '@/components/clinic/status-badge';
import { Button } from '@/components/ui/button';
import type { ClinicConsultationShowProps } from '@/types/clinic';
import clinicRoutes from '@/routes/clinic';

export default function ConsultationShow({ consultation }: ClinicConsultationShowProps) {
    return (
        <>
            <Head title={consultation.reference} />
            <div className="grid gap-6">
                <PageHeader
                    title={consultation.reference}
                    description={`${consultation.patientName} · ${consultation.date}`}
                    actions={<Button asChild variant="outline"><Link href={clinicRoutes.consultations()}><ArrowLeft className="size-4" />Retour</Link></Button>}
                />
                <Panel title="Consultation" contentClassName="space-y-3">
                    <p><strong>Motif :</strong> {consultation.reason}</p>
                    <p><strong>Diagnostic :</strong> {consultation.diagnosis ?? '—'}</p>
                    <StatusBadge label={consultation.status} />
                    <Button><FileText className="size-4" />Valider</Button>
                </Panel>
            </div>
        </>
    );
}
