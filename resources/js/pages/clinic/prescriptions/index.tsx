import { Head } from '@inertiajs/react';
import { ClipboardList } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatCard } from '@/components/clinic/stat-card';
import { StatusBadge } from '@/components/clinic/status-badge';
type Prescription = {
    id: number;
    reference?: string;
    patientName?: string;
    status?: string;
};

type PrescriptionsIndexProps = {
    prescriptions: Prescription[];
    filters: Record<string, never>;
};

export default function PrescriptionsIndex({ prescriptions }: PrescriptionsIndexProps) {
    return (
        <>
            <Head title="Ordonnances" />
            <div className="grid gap-6">
                <PageHeader title="Ordonnances" description="Suivez les ordonnances validées et à délivrer." />
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Ordonnances" value={prescriptions.length} icon={ClipboardList} />
                </div>
                <Panel title="Dernières ordonnances" contentClassName="space-y-3">
                    {prescriptions.map((item) => (
                        <div key={item.id} className="rounded-xl border p-4">
                            <p className="font-semibold">{item.reference ?? item.id}</p>
                            <p className="text-sm text-muted-foreground">{item.patientName ?? 'Patient'}</p>
                            <StatusBadge label={item.status ?? 'Brouillon'} />
                        </div>
                    ))}
                </Panel>
            </div>
        </>
    );
}
