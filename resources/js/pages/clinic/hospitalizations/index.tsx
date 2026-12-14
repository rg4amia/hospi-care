import { Head } from '@inertiajs/react';
import { BedDouble } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatCard } from '@/components/clinic/stat-card';
import { StatusBadge } from '@/components/clinic/status-badge';
type Hospitalization = {
    id: number;
    patientName?: string;
    ward?: string;
    room?: string;
    status?: string;
};

type HospitalizationsIndexProps = {
    hospitalizations: {
        data: Hospitalization[];
    };
    filters: Record<string, never>;
};

export default function HospitalizationsIndex({ hospitalizations }: HospitalizationsIndexProps) {
    const hospitalizationItems = hospitalizations.data;
    return (
        <>
            <Head title="Hospitalisation" />
            <div className="grid gap-6">
                <PageHeader title="Hospitalisation" description="Visualisez les patients hospitalisés et l’occupation des lits." />
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Hospitalisations" value={hospitalizationItems.length} icon={BedDouble} />
                </div>
                <Panel title="Patients hospitalisés" contentClassName="space-y-3">
                    {hospitalizationItems.map((item) => (
                        <div key={item.id} className="rounded-xl border p-4">
                            <p className="font-semibold">{item.patientName ?? 'Patient'}</p>
                            <p className="text-sm text-muted-foreground">{item.ward ?? item.room ?? '—'}</p>
                            <StatusBadge label={item.status ?? 'En cours'} />
                        </div>
                    ))}
                </Panel>
            </div>
        </>
    );
}
