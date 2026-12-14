import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, Save } from 'lucide-react';
import InputError from '@/components/input-error';
import { PageHeader } from '@/components/clinic/page-header';
import { Panel } from '@/components/clinic/panel';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { ClinicPatientFormProps } from '@/types/clinic';
import clinicRoutes from '@/routes/clinic';

export default function PatientEdit({ patient }: ClinicPatientFormProps) {
    return (
        <>
            <Head title="Modifier le patient" />
            <div className="grid gap-6">
                <PageHeader
                    title="Modifier le patient"
                    description="Mettez à jour les informations administratives du dossier."
                    actions={
                        <Button asChild variant="outline">
                            <Link href={clinicRoutes.patients()}>
                                <ArrowLeft className="size-4" />
                                Retour
                            </Link>
                        </Button>
                    }
                />
                <Panel title="Fiche patient" contentClassName="space-y-5">
                    <div className="grid gap-4 md:grid-cols-2">
                        {['Numéro patient', 'Nom', 'Prénom', 'Téléphone', 'Email', 'Date de naissance', 'Adresse', 'Assurance'].map((label) => (
                            <div key={label} className="space-y-2">
                                <Label>{label}</Label>
                                <Input defaultValue={patient?.patientNumber} placeholder={`Modifier ${label.toLowerCase()}`} />
                                <InputError message={undefined} />
                            </div>
                        ))}
                    </div>
                    <div className="flex justify-end gap-2">
                        <Button asChild variant="outline"><Link href={clinicRoutes.patients()}>Annuler</Link></Button>
                        <Button><Save className="size-4" />Enregistrer</Button>
                    </div>
                </Panel>
            </div>
        </>
    );
}
