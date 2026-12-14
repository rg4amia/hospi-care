import type { ReactNode } from 'react';
import { Link } from '@inertiajs/react';
import { ArrowLeft, HeartPulse } from 'lucide-react';
import { Button } from '@/components/ui/button';

export default function PatientLayout({ children, title = 'Portail patient' }: { children: ReactNode; title?: string }) {
    return (
        <div className="min-h-screen bg-gradient-to-b from-background to-secondary/20">
            <header className="border-b bg-background/90 backdrop-blur">
                <div className="mx-auto flex w-full max-w-6xl items-center justify-between gap-4 p-4 md:p-6">
                    <Link href="/" className="flex items-center gap-3">
                        <div className="flex size-10 items-center justify-center rounded-xl bg-primary text-primary-foreground">
                            <HeartPulse className="size-5" />
                        </div>
                        <div>
                            <p className="font-semibold text-foreground">MediCore AI</p>
                            <p className="text-xs text-muted-foreground">{title}</p>
                        </div>
                    </Link>
                    <Button asChild variant="outline" size="sm">
                        <Link href="/">
                            <ArrowLeft className="mr-2 size-4" />
                            Retour
                        </Link>
                    </Button>
                </div>
            </header>
            <main className="mx-auto w-full max-w-6xl p-4 md:p-6">{children}</main>
        </div>
    );
}
