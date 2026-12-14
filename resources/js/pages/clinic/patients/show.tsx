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

export default function PatientShow({ patient, stats, recentAppointments, recentConsultations, recentPrescriptions }: ClinicPatientShowProps) {
    const recentAppointmentItems = recentAppointments.data;
    const recentConsultationItems = recentConsultations.data;
    const recentPrescriptionItems = recentPrescriptions.data;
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
                    <StatCard label="Passages file" value={stats.queueEntries} icon={Phone} tone="orange" />
                    <StatCard label="Documents" value={stats.documents} icon={FileText} tone="violet" />
                </div>

                <Panel title="Identité" contentClassName="space-y-4">
                    <div className="flex items-start gap-4">
                        <PatientAvatar name={patient.name} />
                        <div className="space-y-1 text-sm text-muted-foreground">
                            <p className="text-base font-semibold text-foreground">{patient.name}</p>
                            <p>{patient.patientNumber}</p>
                            <p>{patient.phone ?? 'Téléphone non renseigné'}</p>
                            <StatusBadge label={patient.status} />
                        </div>
                    </div>
                </Panel>

                {patient.duplicate_candidates && patient.duplicate_candidates.length > 0 ? (
                    <Panel title="Doublons potentiels" contentClassName="space-y-3">
                        {patient.duplicate_candidates.map((candidate) => (
                            <div key={candidate.id} className="rounded-xl border p-4">
                                <p className="font-semibold text-foreground">{candidate.name}</p>
                                <p className="text-sm text-muted-foreground">{candidate.patient_number}</p>
                                <p className="text-sm text-muted-foreground">{candidate.phone ?? 'Téléphone non renseigné'}</p>
                            </div>
                        ))}
                    </Panel>
                ) : null}

                <div className="grid gap-6 xl:grid-cols-2">
                    <Panel title="Derniers rendez-vous" contentClassName="space-y-3">
                        {recentAppointmentItems.map((item) => (
                            <div key={item.id} className="rounded-xl border p-4">
                                <p className="font-semibold text-foreground">{item.reference}</p>
                                <p className="text-sm text-muted-foreground">{item.reason}</p>
                                <p className="text-sm text-muted-foreground">{item.scheduledAt}</p>
                                <StatusBadge label={item.status} />
                            </div>
                        ))}
                        <Button asChild variant="outline" className="mt-4 w-full sm:w-auto">
                            <Link href={clinicRoutes.appointments()}>Voir tous les rendez-vous</Link>
                        </Button>
                    </Panel>

                    <Panel title="Dernières consultations" contentClassName="space-y-3">
                        {recentConsultationItems.map((item) => (
                            <div key={item.id} className="rounded-xl border p-4">
                                <p className="font-semibold text-foreground">{item.reference}</p>
                                <p className="text-sm text-muted-foreground">{item.reason}</p>
                                <p className="text-sm text-muted-foreground">{item.date}</p>
                                <StatusBadge label={item.status} />
                            </div>
                        ))}
                        <Button asChild variant="outline" className="mt-4 w-full sm:w-auto">
                            <Link href={clinicRoutes.consultations()}>Voir toutes les consultations</Link>
                        </Button>
                    </Panel>
                </div>

                <Panel title="Ordonnances récentes" contentClassName="space-y-3">
                    {recentPrescriptionItems.length > 0 ? (
                        recentPrescriptionItems.map((item) => (
                            <div key={item.id} className="rounded-xl border p-4">
                                <p className="font-semibold text-foreground">{item.reference ?? `Ordonnance #${item.id}`}</p>
                                <p className="text-sm text-muted-foreground">{item.diagnosis ?? 'Diagnostic non renseigné'}</p>
                                <p className="text-sm text-muted-foreground">{item.prescribed_at ?? 'Date de prescription non renseignée'}</p>
                                <StatusBadge label={item.status ?? 'Brouillon'} />
                            </div>
                        ))
                    ) : (
                        <p className="text-sm text-muted-foreground">Aucune ordonnance récente disponible.</p>
                    )}
                    <Button asChild variant="outline" className="mt-4 w-full sm:w-auto">
                        <Link href={clinicRoutes.prescriptions()}>Voir toutes les ordonnances</Link>
                    </Button>
                </Panel>
            </div>
        </>
    );
}
