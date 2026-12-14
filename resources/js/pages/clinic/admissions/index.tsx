import { Head } from '@inertiajs/react';
import { Building2 } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatCard } from '@/components/clinic/stat-card';
import { StatusBadge } from '@/components/clinic/status-badge';
type Admission = {
    id: number;
    patientName?: string;
    service?: string;
    room?: string;
    status?: string;
};

type AdmissionsIndexProps = {
    admissions: {
        data: Admission[];
    };
    filters: { search?: string };
};

export default function AdmissionsIndex({ admissions }: AdmissionsIndexProps) {
    const admissionItems = admissions.data;
    return (
        <>
            <Head title="Admissions" />
            <div className="grid gap-6">
                <PageHeader title="Admissions" description="Suivez les admissions orientées vers les services." />
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Admissions" value={admissionItems.length} icon={Building2} />
                </div>
                <Panel title="Admissions récentes" contentClassName="space-y-3">
                    {admissionItems.map((item) => (
                        <div key={item.id} className="rounded-xl border p-4">
                            <p className="font-semibold">{item.patientName ?? item.service ?? 'Admission'}</p>
                            <p className="text-sm text-muted-foreground">{item.service ?? '—'}</p>
                            <StatusBadge label={item.status ?? 'En cours'} />
                        </div>
                    ))}
                </Panel>
            </div>
        </>
    );
}
