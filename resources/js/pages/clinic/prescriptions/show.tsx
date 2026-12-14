import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, Download, FileText } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatusBadge } from '@/components/clinic/status-badge';
import { Button } from '@/components/ui/button';
import type { ClinicPrescriptionShowProps } from '@/types/clinic';
import clinicRoutes from '@/routes/clinic';

export default function PrescriptionShow({ prescription }: ClinicPrescriptionShowProps) {
    return (
        <>
            <Head title={prescription.reference ?? 'Ordonnance'} />
            <div className="grid gap-6">
                <PageHeader
                    title={prescription.reference ?? 'Ordonnance'}
                    description={`${prescription.patient_name ?? 'Patient'} · ${prescription.prescriber_name ?? 'Prescripteur'}`}
                    actions={
                        <>
                            <Button asChild variant="outline">
                                <Link href={clinicRoutes.prescriptions()}>
                                    <ArrowLeft className="size-4" />
                                    Retour
                                </Link>
                            </Button>
                            <Button asChild variant="outline">
                                <Link href={clinicRoutes.prescriptions.pdf(prescription.id)}>
                                    <Download className="size-4" />
                                    PDF
                                </Link>
                            </Button>
                        </>
                    }
                />

                <div className="grid gap-4 md:grid-cols-3">
                    <Panel title="Statut" contentClassName="space-y-3">
                        <StatusBadge label={prescription.status ?? 'Brouillon'} />
                        <p className="text-sm text-muted-foreground">Délivrée le {prescription.delivered_at ?? '—'}</p>
                    </Panel>
                    <Panel title="Contexte" contentClassName="space-y-2 md:col-span-2">
                        <p><strong>Patient :</strong> {prescription.patient_name ?? '—'}</p>
                        <p><strong>Prescripteur :</strong> {prescription.prescriber_name ?? '—'}</p>
                        <p><strong>Diagnostic :</strong> {prescription.diagnosis ?? '—'}</p>
                        <p><strong>Prescrite le :</strong> {prescription.prescribed_at ?? '—'}</p>
                    </Panel>
                </div>

                <Panel title="Lignes d’ordonnance" contentClassName="space-y-3">
                    {(prescription.items ?? []).length > 0 ? (
                        prescription.items?.map((item) => (
                            <div key={item.id} className="rounded-xl border p-4">
                                <p className="font-semibold">{item.medication}</p>
                                <p className="text-sm text-muted-foreground">{item.dosage ?? 'Dosage non précisé'} · Qté {item.quantity}</p>
                                <p className="text-sm text-muted-foreground">{item.instructions ?? 'Aucune instruction'}</p>
                            </div>
                        ))
                    ) : (
                        <p className="text-sm text-muted-foreground">Aucune ligne d’ordonnance.</p>
                    )}
                </Panel>

                <Panel title="Délivrance" contentClassName="space-y-3">
                    <p className="text-sm text-muted-foreground">
                        La délivrance complète s’effectue via l’API pharmacie. Cette page sert de point d’appui métier pour consulter l’ordonnance et télécharger le PDF.
                    </p>
                    <Button asChild>
                        <Link href={clinicRoutes.prescriptions.pdf(prescription.id)}>
                            <FileText className="size-4" />
                            Télécharger le PDF
                        </Link>
                    </Button>
                </Panel>
            </div>
        </>
    );
}
