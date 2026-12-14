import { Head } from '@inertiajs/react';
import { Video } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatCard } from '@/components/clinic/stat-card';
import { StatusBadge } from '@/components/clinic/status-badge';
type Teleconsultation = {
    id: number;
    reference?: string;
    patientName?: string;
    status?: string;
};

type TeleconsultationsIndexProps = {
    teleconsultations: {
        data: Teleconsultation[];
    };
    filters: Record<string, never>;
};

export default function TeleconsultationsIndex({ teleconsultations }: TeleconsultationsIndexProps) {
    const teleconsultationItems = teleconsultations.data;
    return (
        <>
            <Head title="Téléconsultation" />
            <div className="grid gap-6">
                <PageHeader title="Téléconsultation" description="Consultez les sessions vidéo et les salles d’attente virtuelles." />
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Sessions" value={teleconsultationItems.length} icon={Video} />
                </div>
                <Panel title="Sessions" contentClassName="space-y-3">
                    {teleconsultationItems.map((item) => (
                        <div key={item.id} className="rounded-xl border p-4">
                            <p className="font-semibold">{item.reference ?? item.id}</p>
                            <p className="text-sm text-muted-foreground">{item.patientName ?? 'Patient'}</p>
                            <StatusBadge label={item.status ?? 'Planifiée'} />
                        </div>
                    ))}
                </Panel>
            </div>
        </>
    );
}
