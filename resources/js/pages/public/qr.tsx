import { Head } from '@inertiajs/react';
import PatientLayout from '@/layouts/patient-layout';

export default function PublicQrPage({ value = 'MediCore AI' }: { value?: string }) {
    return (
        <PatientLayout title="Accès rapide QR">
            <Head title="QR public" />
            <div className="grid gap-6 text-center">
                <div className="mx-auto max-w-md space-y-3">
                    <h1 className="text-2xl font-bold tracking-tight text-foreground">Scannez ce QR code</h1>
                    <p className="text-sm text-muted-foreground">Accès public à la page MediCore correspondant au contexte transmis.</p>
                </div>
                <div className="mx-auto rounded-3xl border bg-card p-6 shadow-sm">
                    <div className="grid h-[220px] w-[220px] place-items-center rounded-2xl border-8 border-dashed border-muted-foreground/30 bg-background text-center text-xs text-muted-foreground">
                        <span>{value}</span>
                    </div>
                </div>
            </div>
        </PatientLayout>
    );
}
