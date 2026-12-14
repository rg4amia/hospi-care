import { Head } from '@inertiajs/react';
import { FlaskConical } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatCard } from '@/components/clinic/stat-card';
import { StatusBadge } from '@/components/clinic/status-badge';
type LaboratoryRequest = {
    id: number;
    reference?: string;
    patientName?: string;
    status?: string;
};

type LaboratoryRequestsIndexProps = {
    laboratoryRequests: {
        data: LaboratoryRequest[];
    };
    filters: Record<string, never>;
};

export default function LaboratoryRequestsIndex({ laboratoryRequests }: LaboratoryRequestsIndexProps) {
    const laboratoryRequestItems = laboratoryRequests.data;
    return (
        <>
            <Head title="Laboratoire & imagerie" />
            <div className="grid gap-6">
                <PageHeader title="Laboratoire & imagerie" description="Consultez les demandes de biologie et d’imagerie." />
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Demandes" value={laboratoryRequestItems.length} icon={FlaskConical} />
                </div>
                <Panel title="Demandes récentes" contentClassName="space-y-3">
                    {laboratoryRequestItems.map((item) => (
                        <div key={item.id} className="rounded-xl border p-4">
                            <p className="font-semibold">{item.reference ?? item.id}</p>
                            <p className="text-sm text-muted-foreground">{item.patientName ?? 'Patient'}</p>
                            <StatusBadge label={item.status ?? 'En attente'} />
                        </div>
                    ))}
                </Panel>
            </div>
        </>
    );
}
