import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, FileText } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { Button } from '@/components/ui/button';
import { consultations as consultationsRoute } from '@/routes/clinic';

export default function ConsultationCreate() {
    return (
        <>
            <Head title="Nouvelle consultation" />
            <div className="grid gap-6">
                <PageHeader
                    title="Nouvelle consultation"
                    description="Saisissez le motif, les constantes et le diagnostic."
                    actions={<Button asChild variant="outline"><Link href={clinicRoutes.consultations.create()}>Retour</Link></Button>}
                />
                <Panel title="Consultation" contentClassName="space-y-3">
                    <p>Motif · Antécédents · Constantes · Diagnostic · Prescription</p>
                    <Button><FileText className="size-4" />Enregistrer</Button>
                </Panel>
            </div>
        </>
    );
}
