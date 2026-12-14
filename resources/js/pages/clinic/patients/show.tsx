import { Head, Link } from '@inertiajs/react';
import { CalendarDays, FileText, Phone, UserPlus } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { PatientAvatar } from '@/components/clinic/patient-avatar';
import { StatCard } from '@/components/clinic/stat-card';
import { StatusBadge } from '@/components/clinic/status-badge';
import { Button } from '@/components/ui/button';
import type { ClinicPatientShowProps } from '@/types/clinic';
import clinicRoutes from '@/routes/clinic';

export default function PatientShow({ patient, stats, recentAppointments, recentConsultations }: ClinicPatientShowProps) {
    return (
        <>
            <Head title={patient.name} />

            <div className="grid gap-6">
                <PageHeader
                    title={patient.name}
                    description={`Dossier ${patient.patientNumber}`}
                    actions={
                        <>
                            <Button asChild variant="outline">
                                <Link href={clinicRoutes.patients()}>Retour à la liste</Link>
                            </Button>
                            <Button asChild>
                                <Link href={clinicRoutes.patients()}>
                                    <UserPlus className="size-4" />
                                    Modifier
                                </Link>
                            </Button>
                        </>
                    }
                />

                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Rendez-vous" value={stats.appointments} icon={CalendarDays} />
                    <StatCard label="Consultations" value={stats.consultations} icon={FileText} tone="green" />
                    <StatCard label="Passages file" value={stats.queueEntries} icon={UserPlus} tone="violet" />
                    <StatCard label="Documents" value={stats.documents} icon={FileText} tone="orange" />
                </div>

                <div className="grid gap-6 lg:grid-cols-[320px_minmax(0,1fr)]">
                    <Panel title="Informations patient" contentClassName="space-y-4">
                        <div className="flex items-center gap-4">
                            <PatientAvatar name={patient.name} className="size-14 text-base" />
                            <div>
                                <p className="text-lg font-semibold text-foreground">{patient.name}</p>
                                <p className="text-sm text-muted-foreground">{patient.patientNumber}</p>
                                <div className="mt-2"><StatusBadge label={patient.status} /></div>
                            </div>
                        </div>
                        <div className="space-y-2 text-sm text-muted-foreground">
                            <p><span className="font-medium text-foreground">Téléphone :</span> {patient.phone ?? '—'}</p>
                            <p><span className="font-medium text-foreground">Naissance :</span> {patient.birthDate ?? '—'}</p>
                            <p><span className="font-medium text-foreground">Groupe sanguin :</span> {patient.bloodGroup ?? '—'}</p>
                            <p><span className="font-medium text-foreground">Assurance :</span> {patient.insurance ?? '—'}</p>
                            <p><span className="font-medium text-foreground">Contact urgence :</span> {patient.emergencyContact ?? '—'}</p>
                        </div>
                    </Panel>

                    <div className="grid gap-6">
                        <Panel title="Rendez-vous récents">
                            <div className="space-y-3">
                                {recentAppointments.map((item) => (
                                    <div key={item.id} className="flex flex-col gap-2 rounded-xl border p-4 sm:flex-row sm:items-center sm:justify-between">
                                        <div>
                                            <p className="font-semibold text-foreground">{item.reference}</p>
                                            <p className="text-sm text-muted-foreground">{item.doctorName} · {item.specialty}</p>
                                        </div>
                                        <div className="flex items-center gap-3">
                                            <p className="text-sm text-muted-foreground">{item.scheduledAt}</p>
                                            <StatusBadge label={item.status} />
                                        </div>
                                    </div>
                                ))}
                            </div>
                            <Button asChild variant="outline" className="mt-4 w-full sm:w-auto">
                                <Link href={clinicRoutes.appointments()}>Voir tous les rendez-vous</Link>
                            </Button>
                        </Panel>

                        <Panel title="Consultations récentes">
                            <div className="space-y-3">
                                {recentConsultations.map((item) => (
                                    <div key={item.id} className="flex flex-col gap-2 rounded-xl border p-4 sm:flex-row sm:items-center sm:justify-between">
                                        <div>
                                            <p className="font-semibold text-foreground">{item.reference}</p>
                                            <p className="text-sm text-muted-foreground">{item.reason}</p>
                                        </div>
                                        <div className="flex items-center gap-3">
                                            <p className="text-sm text-muted-foreground">{item.date}</p>
                                            <StatusBadge label={item.status} />
                                        </div>
                                    </div>
                                ))}
                            </div>
                            <Button asChild variant="outline" className="mt-4 w-full sm:w-auto">
                                <Link href={consultations()}>Voir toutes les consultations</Link>
                            </Button>
                        </Panel>
                    </div>
                </div>
            </div>
        </>
    );
}
