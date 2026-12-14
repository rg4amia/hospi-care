import { Head, Link } from '@inertiajs/react';
import { ClipboardList, Download, Eye } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { Button } from '@/components/ui/button';
import { StatCard } from '@/components/clinic/stat-card';
import { StatusBadge } from '@/components/clinic/status-badge';
import clinicRoutes from '@/routes/clinic';

type Prescription = {
    id: number;
    reference?: string;
    patientName?: string;
    status?: string;
};

type PrescriptionsIndexProps = {
    prescriptions: {
        data: Prescription[];
    };
    filters: Record<string, never>;
};

export default function PrescriptionsIndex({ prescriptions }: PrescriptionsIndexProps) {
    const prescriptionItems = prescriptions.data;
    return (
        <>
            <Head title="Ordonnances" />
            <div className="grid gap-6">
                <PageHeader title="Ordonnances" description="Suivez les ordonnances validées et à délivrer." />
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Ordonnances" value={prescriptionItems.length} icon={ClipboardList} />
                </div>
                <Panel title="Dernières ordonnances" contentClassName="space-y-3">
                    {prescriptionItems.map((item) => (
                        <div key={item.id} className="rounded-xl border p-4">
                            <div className="flex items-start justify-between gap-4">
                                <div>
                                    <p className="font-semibold">{item.reference ?? item.id}</p>
                                    <p className="text-sm text-muted-foreground">{item.patientName ?? 'Patient'}</p>
                                </div>
                                <StatusBadge label={item.status ?? 'Brouillon'} />
                            </div>
                            <div className="mt-3 flex flex-wrap gap-3">
                                <Button asChild variant="outline" size="sm">
                                    <Link href={clinicRoutes.prescriptions.show(item.id)}>
                                        <Eye className="mr-2 size-4" />
                                        Voir
                                    </Link>
                                </Button>
                                <Button asChild variant="outline" size="sm">
                                    <Link href={clinicRoutes.prescriptions.pdf(item.id)}>
                                        <Download className="mr-2 size-4" />
                                        PDF
                                    </Link>
                                </Button>
                            </div>
                        </div>
                    ))}
                </Panel>
            </div>
        </>
    );
}
