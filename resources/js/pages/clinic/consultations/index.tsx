import { Head, Link } from '@inertiajs/react';
import { Stethoscope, FileText, AlertCircle } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatCard } from '@/components/clinic/stat-card';
import { StatusBadge } from '@/components/clinic/status-badge';
import { Button } from '@/components/ui/button';
import type { ClinicConsultationsIndexProps } from '@/types/clinic';
import clinicRoutes from '@/routes/clinic';

export default function ConsultationsIndex({ consultations: consultationItems, stats }: ClinicConsultationsIndexProps) {
    const consultationList = consultationItems.data;
    return (
        <>
            <Head title="Consultations" />
            <div className="grid gap-6">
                <PageHeader
                    title="Consultations"
                    description="Suivez les consultations en cours, terminées et urgentes."
                    actions={<Button asChild><Link href={clinicRoutes.consultations.create()}>Nouvelle consultation</Link></Button>}
                />
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Total" value={stats.total} icon={FileText} />
                    <StatCard label="En cours" value={stats.inProgress} icon={Stethoscope} tone="orange" />
                    <StatCard label="Terminées" value={stats.completed} icon={FileText} tone="green" />
                    <StatCard label="Urgentes" value={stats.urgent} icon={AlertCircle} tone="red" />
                </div>
                <Panel title="Consultations" contentClassName="overflow-x-auto">
                    <table className="w-full text-sm">
                        <thead><tr className="border-b text-left text-xs uppercase tracking-wide text-muted-foreground"><th className="px-3 py-3">Référence</th><th className="px-3 py-3">Patient</th><th className="px-3 py-3">Médecin</th><th className="px-3 py-3">Motif</th><th className="px-3 py-3">Date</th><th className="px-3 py-3">Statut</th></tr></thead>
                        <tbody>{consultationList.map((item) => (<tr key={item.id} className="border-b last:border-b-0"><td className="px-3 py-4 font-medium text-foreground">{item.reference}</td><td className="px-3 py-4 text-muted-foreground">{item.patientName}</td><td className="px-3 py-4 text-muted-foreground">{item.doctorName}</td><td className="px-3 py-4 text-muted-foreground">{item.reason}</td><td className="px-3 py-4 text-muted-foreground">{item.date}</td><td className="px-3 py-4"><StatusBadge label={item.status} /></td></tr>))}</tbody>
                    </table>
                </Panel>
            </div>
        </>
    );
}
