import { Head, Link } from '@inertiajs/react';
import { UserPlus, Users, UserRoundCheck, Clock3 } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { PatientAvatar } from '@/components/clinic/patient-avatar';
import { StatCard } from '@/components/clinic/stat-card';
import { StatusBadge } from '@/components/clinic/status-badge';
import { GlobalSearch } from '@/components/clinic/global-search';
import { Button } from '@/components/ui/button';
import type { ClinicPatientIndexProps } from '@/types/clinic';
import clinicRoutes from '@/routes/clinic';

export default function PatientsIndex({ patients, stats }: ClinicPatientIndexProps) {
    const results = patients.data.map((patient) => ({
        title: patient.name,
        description: patient.patientNumber,
        href: clinicRoutes.patients.show.url({ patient: patient.id }),
        category: 'Patient',
    }));

    return (
        <>
            <Head title="Patients" />
            <div className="grid gap-6">
                <PageHeader title="Patients" description="Consultez la liste des patients et accédez rapidement à leur dossier." actions={<Button asChild><Link href={clinicRoutes.patients.create()}><UserPlus className="size-4" />Nouveau patient</Link></Button>} />
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Total patients" value={stats.total} icon={Users} />
                    <StatCard label="Actifs" value={stats.active} icon={UserRoundCheck} tone="green" />
                    <StatCard label="À vérifier" value={stats.waitingVerification} icon={Clock3} tone="orange" />
                    <StatCard label="Aujourd’hui" value={stats.today} icon={Users} tone="violet" />
                </div>
                <GlobalSearch results={results} />
                <Panel title="Liste des patients" description="Vue connectée aux données métier." contentClassName="overflow-x-auto">
                    <table className="w-full text-sm">
                        <thead><tr className="border-b text-left text-xs uppercase tracking-wide text-muted-foreground"><th className="px-3 py-3">Patient</th><th className="px-3 py-3">Dossier</th><th className="px-3 py-3">Naissance</th><th className="px-3 py-3">Téléphone</th><th className="px-3 py-3">Statut</th></tr></thead>
                        <tbody>{patients.data.map((patient) => (<tr key={patient.id} className="border-b last:border-b-0"><td className="px-3 py-4"><div className="flex items-center gap-3"><PatientAvatar name={patient.name} /><div><p className="font-semibold text-foreground">{patient.name}</p><p className="text-xs text-muted-foreground">{patient.gender ?? 'Sexe non renseigné'}</p></div></div></td><td className="px-3 py-4 text-muted-foreground">{patient.patientNumber}</td><td className="px-3 py-4 text-muted-foreground">{patient.birthDate ?? '—'}</td><td className="px-3 py-4 text-muted-foreground">{patient.phone ?? '—'}</td><td className="px-3 py-4"><StatusBadge label={patient.status} /></td></tr>))}</tbody>
                    </table>
                </Panel>
            </div>
        </>
    );
}
