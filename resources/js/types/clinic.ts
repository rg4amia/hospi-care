export type ClinicPatient = {
    id: number;
    patientNumber: string;
    name: string;
    gender?: string;
    birthDate?: string;
    phone?: string;
    address?: string;
    status: string;
    avatarUrl?: string | null;
    age?: string;
    bloodGroup?: string;
    insurance?: string;
    emergencyContact?: string;
    createdAt?: string;
};

export type ClinicPatientForm = {
    patientNumber?: string;
    lastName?: string;
    firstName?: string;
    gender?: string;
    birthDate?: string;
    phone?: string;
    email?: string;
    address?: string;
    insurance?: string;
    emergencyContact?: string;
    notes?: string;
};

export type ClinicAppointment = {
    id: number;
    reference: string;
    patientName: string;
    doctorName: string;
    specialty: string;
    scheduledAt: string;
    duration?: string;
    status: string;
    reason?: string;
};

export type ClinicQueueTicket = {
    id: number;
    ticket: string;
    patientName: string;
    service: string;
    arrivalTime: string;
    waitingTime: string;
    status: string;
    priority?: string;
};

export type ClinicConsultation = {
    id: number;
    reference: string;
    patientName: string;
    doctorName: string;
    reason: string;
    date: string;
    status: string;
    diagnosis?: string;
    note?: string;
};

export type ClinicPatientDuplicateCandidate = {
    id: number;
    patient_number: string;
    name: string;
    phone?: string | null;
};

export type ClinicPrescriptionItem = {
    id: number;
    medication: string;
    dosage?: string | null;
    instructions?: string | null;
    quantity: number;
    matched_medication_id?: number | null;
};

export type ClinicPrescription = {
    id: number;
    facility_id?: number;
    patient_id?: number;
    prescriber_id?: number;
    reference?: string;
    diagnosis?: string | null;
    status?: string;
    patient_name?: string | null;
    prescriber_name?: string | null;
    prescribed_at?: string | null;
    validated_at?: string | null;
    ready_at?: string | null;
    delivered_at?: string | null;
    items?: ClinicPrescriptionItem[];
};

export type ClinicMedicationStock = {
    id: number;
    name: string;
    code?: string | null;
    unit?: string | null;
    strength?: string | null;
    available_stock?: number | null;
};

export type ClinicPrescriptionShowProps = {
    prescription: ClinicPrescription;
    medications: ClinicMedicationStock[];
};

export type ClinicPatientShowProps = {
    patient: ClinicPatient & {
        duplicate_candidates?: ClinicPatientDuplicateCandidate[];
    };
    stats: {
        appointments: number;
        consultations: number;
        queueEntries: number;
        documents: number;
    };
    recentAppointments: {
        data: ClinicAppointment[];
    };
    recentConsultations: {
        data: ClinicConsultation[];
    };
    recentPrescriptions: {
        data: ClinicPrescription[];
    };
};

export type ClinicPatientIndexProps = {
    patients: {
        data: ClinicPatient[];
    };
    stats: {
        total: number;
        active: number;
        waitingVerification: number;
        today: number;
    };
};

export type ClinicPatientFormProps = {
    patient?: ClinicPatientForm;
};

export type ClinicAppointmentShowProps = {
    appointment: ClinicAppointment;
};

export type ClinicConsultationShowProps = {
    consultation: ClinicConsultation;
};

export type ClinicAppointmentsIndexProps = {
    appointments: {
        data: ClinicAppointment[];
    };
    stats: {
        total: number;
        confirmed: number;
        pending: number;
        completed: number;
    };
};

export type ClinicQueueIndexProps = {
    tickets: {
        data: ClinicQueueTicket[];
    };
    stats: {
        waiting: number;
        called: number;
        inProgress: number;
        averageWait: string;
    };
};

export type ClinicQueueDisplayProps = {
    current: ClinicQueueTicket | null;
    next: ClinicQueueTicket[];
    serviceName: string;
};

export type ClinicConsultationsIndexProps = {
    consultations: {
        data: ClinicConsultation[];
    };
    stats: {
        total: number;
        inProgress: number;
        completed: number;
        urgent: number;
    };
};
