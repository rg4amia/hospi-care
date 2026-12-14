import { Head } from '@inertiajs/react';
import { Activity } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatCard } from '@/components/clinic/stat-card';
import { StatusBadge } from '@/components/clinic/status-badge';
type NursingCare = {
    id: number;
    title?: string;
    name?: string;
    description?: string;
    status?: string;
};

type NursingCaresIndexProps = {
    nursingCares: {
        data: NursingCare[];
    };
    filters: Record<string, never>;
};

export default function NursingCaresIndex({ nursingCares }: NursingCaresIndexProps) {
    const nursingCareItems = nursingCares.data;

    return (
        <>
            <Head title="Soins infirmiers" />
            <div className="grid gap-6">
                <PageHeader title="Soins infirmiers" description="Suivez les soins planifiés et réalisés." />
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Soins" value={nursingCareItems.length} icon={Activity} />
                </div>
                <Panel title="Actes" contentClassName="space-y-3">
                    {nursingCareItems.map((item) => (
                        <div key={item.id} className="rounded-xl border p-4">
                            <p className="font-semibold">{item.title ?? item.name ?? 'Soin'}</p>
                            <p className="text-sm text-muted-foreground">{item.description ?? '—'}</p>
                            <StatusBadge label={item.status ?? 'Planifié'} />
                        </div>
                    ))}
                </Panel>
            </div>
        </>
    );
}
