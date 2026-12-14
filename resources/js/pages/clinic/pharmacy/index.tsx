import { Head } from '@inertiajs/react';
import { Pill } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatCard } from '@/components/clinic/stat-card';
type Medication = {
    id: number;
    name?: string;
    reference?: string;
    stock?: string;
};

type PharmacyIndexProps = {
    medications: Medication[];
    filters: Record<string, never>;
};

export default function PharmacyIndex({ medications }: PharmacyIndexProps) {
    return (
        <>
            <Head title="Pharmacie & stock" />
            <div className="grid gap-6">
                <PageHeader title="Pharmacie & stock" description="Consultez les médicaments et l’état du stock." />
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Références" value={medications.length} icon={Pill} />
                </div>
                <Panel title="Stock" contentClassName="space-y-3">
                    {medications.map((item) => (
                        <div key={item.id} className="rounded-xl border p-4">
                            <p className="font-semibold">{item.name ?? item.reference ?? 'Médicament'}</p>
                            <p className="text-sm text-muted-foreground">{item.stock ?? '—'}</p>
                        </div>
                    ))}
                </Panel>
            </div>
        </>
    );
}
