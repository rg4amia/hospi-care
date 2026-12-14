import { Head } from '@inertiajs/react';
import { PageHeader } from '@/components/clinic/page-header';
import { GlobalSearch, type GlobalSearchResult } from '@/components/clinic/global-search';

const results: GlobalSearchResult[] = [];

export default function ClinicSearchPage() {
    return (
        <>
            <Head title="Recherche globale" />
            <div className="grid gap-6">
                <PageHeader title="Recherche globale" description="Recherchez rapidement un patient, un rendez-vous ou une consultation." />
                <GlobalSearch results={results} />
            </div>
        </>
    );
}
