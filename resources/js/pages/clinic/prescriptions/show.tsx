import { Form, Head, Link } from '@inertiajs/react';
import { useState, type FormEvent } from 'react';
import { ArrowLeft, Download, FileText, LoaderCircle, Package } from 'lucide-react';
import pharmacyController from '@/actions/App/Http/Controllers/Api/V1/PharmacyController';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { StatusBadge } from '@/components/clinic/status-badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import type { ClinicMedicationStock, ClinicPrescriptionShowProps } from '@/types/clinic';
import clinicRoutes from '@/routes/clinic';

function findMatchingMedicationId(itemMedication: string, medications: ClinicMedicationStock[]): string {
    const lowerMedication = itemMedication.toLowerCase();
    const match = medications.find((medication) => lowerMedication.includes(medication.name.toLowerCase()));

    return match ? String(match.id) : '';
}

export default function PrescriptionShow({ prescription: initialPrescription, medications }: ClinicPrescriptionShowProps) {
    const [prescription, setPrescription] = useState(initialPrescription);
    const [successMessage, setSuccessMessage] = useState<string | null>(null);
    const [errorMessage, setErrorMessage] = useState<string | null>(null);
    const [submitting, setSubmitting] = useState(false);

    const isDelivered = prescription.status === 'Délivrée';

    async function handleSubmit(event: FormEvent<HTMLFormElement>): Promise<void> {
        event.preventDefault();

        if (isDelivered) {
            return;
        }

        setSubmitting(true);
        setErrorMessage(null);
        setSuccessMessage(null);

        const formData = new FormData(event.currentTarget);

        try {
            const response = await fetch(pharmacyController.dispense.url({ prescription: prescription.id }), {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData,
                credentials: 'same-origin',
            });

            const payload = await response.json().catch(() => null);

            if (!response.ok) {
                setErrorMessage(payload?.message ?? 'La délivrance a échoué.');
                return;
            }

            setPrescription(payload.data);
            setSuccessMessage('Ordonnance délivrée avec succès.');
        } catch {
            setErrorMessage('Impossible de contacter le service de délivrance.');
        } finally {
            setSubmitting(false);
        }
    }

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

                <Panel title="Délivrance pharmacie" contentClassName="space-y-4">
                    {successMessage ? <p className="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-700">{successMessage}</p> : null}
                    {errorMessage ? <p className="rounded-lg border border-destructive/20 bg-destructive/5 px-3 py-2 text-sm text-destructive">{errorMessage}</p> : null}

                    {isDelivered ? (
                        <p className="text-sm text-muted-foreground">Cette ordonnance est déjà délivrée.</p>
                    ) : (
                        <Form onSubmit={handleSubmit} className="space-y-4">
                            <input type="hidden" name="reason" value={`Délivrance de l’ordonnance ${prescription.reference ?? ''}`} />

                            <div className="space-y-3">
                                {(prescription.items ?? []).map((item, index) => {
                                    const matchingMedicationId = findMatchingMedicationId(item.medication, medications);

                                    return (
                                        <div key={item.id} className="grid gap-3 rounded-xl border p-4 md:grid-cols-[2fr_1fr_1fr]">
                                            <div className="space-y-2">
                                                <Label htmlFor={`medication-${item.id}`}>Médicament du stock</Label>
                                                <Select defaultValue={matchingMedicationId} name={`items[${index}][medication_id]`} required>
                                                    <SelectTrigger id={`medication-${item.id}`}>
                                                        <SelectValue placeholder="Sélectionner" />
                                                    </SelectTrigger>
                                                    <SelectContent>
                                                        {medications.map((medication) => (
                                                            <SelectItem key={medication.id} value={String(medication.id)}>
                                                                {medication.name}
                                                                {medication.strength ? ` · ${medication.strength}` : ''}
                                                                {medication.available_stock !== null && medication.available_stock !== undefined ? ` · stock ${medication.available_stock}` : ''}
                                                            </SelectItem>
                                                        ))}
                                                    </SelectContent>
                                                </Select>
                                            </div>

                                            <div className="space-y-2">
                                                <Label htmlFor={`quantity-${item.id}`}>Quantité</Label>
                                                <Input
                                                    id={`quantity-${item.id}`}
                                                    name={`items[${index}][quantity]`}
                                                    type="number"
                                                    min={1}
                                                    defaultValue={item.quantity}
                                                    required
                                                />
                                            </div>

                                            <div className="flex items-end text-sm text-muted-foreground">
                                                <p>
                                                    {item.quantity} unité(s) demandée(s) · {item.dosage ?? 'dosage non précisé'}
                                                </p>
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>

                            <div className="flex flex-wrap items-center gap-3">
                                <Button type="submit" disabled={submitting}>
                                    {submitting ? <LoaderCircle className="size-4 animate-spin" /> : <Package className="size-4" />}
                                    Délivrer l’ordonnance
                                </Button>
                                <Button asChild variant="outline">
                                    <Link href={clinicRoutes.prescriptions.pdf(prescription.id)}>
                                        <FileText className="size-4" />
                                        Télécharger le PDF
                                    </Link>
                                </Button>
                            </div>
                        </Form>
                    )}
                </Panel>
            </div>
        </>
    );
}
