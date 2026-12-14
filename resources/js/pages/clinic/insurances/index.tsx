import { Head } from '@inertiajs/react';
import { ShieldCheck } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatCard } from '@/components/clinic/stat-card';
import { StatusBadge } from '@/components/clinic/status-badge';
type Insurance = {
    id: number;
    name?: string;
    provider?: string;
    coverageRate?: string;
    status?: string;
};

type InsurancesIndexProps = {
    insurances: {
        data: Insurance[];
    };
    filters: Record<string, never>;
};

export default function InsurancesIndex({ insurances }: InsurancesIndexProps) {
    const insuranceItems = insurances.data;
    return (
        <>
            <Head title="Assurances" />
            <div className="grid gap-6">
                <PageHeader title="Assurances" description="Suivez les assureurs et les taux de prise en charge." />
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Assurances" value={insuranceItems.length} icon={ShieldCheck} />
                </div>
                <Panel title="Assureurs" contentClassName="space-y-3">
                    {insuranceItems.map((item) => (
                        <div key={item.id} className="rounded-xl border p-4">
                            <p className="font-semibold">{item.name ?? item.provider ?? 'Assureur'}</p>
                            <p className="text-sm text-muted-foreground">{item.coverageRate ?? '—'}</p>
                            <StatusBadge label={item.status ?? 'Actif'} />
                        </div>
                    ))}
                </Panel>
            </div>
        </>
    );
}
