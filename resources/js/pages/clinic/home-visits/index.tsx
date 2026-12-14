import { Head } from '@inertiajs/react';
import { MapPin } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatCard } from '@/components/clinic/stat-card';
import { StatusBadge } from '@/components/clinic/status-badge';
type HomeVisit = {
    id: number;
    patientName?: string;
    reference?: string;
    address?: string;
    status?: string;
};

type HomeVisitsIndexProps = {
    homeVisits: {
        data: HomeVisit[];
    };
    filters: Record<string, never>;
};

export default function HomeVisitsIndex({ homeVisits }: HomeVisitsIndexProps) {
    const homeVisitItems = homeVisits.data;
    return (
        <>
            <Head title="Visites à domicile" />
            <div className="grid gap-6">
                <PageHeader title="Visites à domicile" description="Suivez les visites planifiées et les adresses." />
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Visites" value={homeVisitItems.length} icon={MapPin} />
                </div>
                <Panel title="Visites" contentClassName="space-y-3">
                    {homeVisitItems.map((item) => (
                        <div key={item.id} className="rounded-xl border p-4">
                            <p className="font-semibold">{item.patientName ?? item.reference ?? 'Visite'}</p>
                            <p className="text-sm text-muted-foreground">{item.address ?? '—'}</p>
                            <StatusBadge label={item.status ?? 'Planifiée'} />
                        </div>
                    ))}
                </Panel>
            </div>
        </>
    );
}
