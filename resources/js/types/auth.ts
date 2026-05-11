export type User = {
    id: number;
    name: string;
    email: string;
    role: 'citizen' | 'representative' | 'admin';
    phone?: string;
    avatar?: string;
    locale: string;
    district_id?: number;
    representative?: Representative;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
};

export type Auth = {
    user: User | null;
};

export type District = {
    id: number;
    name: string;
    name_ml: string;
    complaints_count?: number;
};

export type Constituency = {
    id: number;
    name: string;
    name_ml: string;
    district_id: number;
    type: 'mla' | 'mp';
    number?: number;
    district?: District;
};

export type Category = {
    id: number;
    name: string;
    name_ml: string;
    icon: string;
    color: string;
    complaints_count?: number;
};

export type RepresentativeWork = {
    id: number;
    representative_id: number;
    title: string;
    title_ml?: string;
    description?: string;
    description_ml?: string;
    category: 'infrastructure' | 'welfare' | 'education' | 'health' | 'environment' | 'other';
    completed_at?: string;
    created_at: string;
};

export type Representative = {
    id: number;
    user_id: number;
    constituency_id: number;
    party: string;
    party_ml?: string;
    photo?: string;
    bio?: string;
    bio_ml?: string;
    office_address?: string;
    office_phone?: string;
    is_active: boolean;
    complaints_count?: number;
    resolved_count?: number;
    pending_count?: number;
    in_progress_count?: number;
    acknowledged_count?: number;
    rejected_count?: number;
    resolution_rate?: number;
    user?: User;
    constituency?: Constituency;
    works?: RepresentativeWork[];
};

export type ComplaintReply = {
    id: number;
    complaint_id: number;
    user_id: number;
    content: string;
    is_official: boolean;
    user?: User;
    created_at: string;
};

export type Complaint = {
    id: number;
    user_id: number;
    representative_id?: number;
    category_id: number;
    district_id: number;
    title: string;
    description: string;
    location?: string;
    latitude?: number | null;
    longitude?: number | null;
    pole_number?: string | null;
    photo?: string;
    status: 'pending' | 'acknowledged' | 'in_progress' | 'resolved' | 'rejected';
    is_public: boolean;
    upvotes_count: number;
    verified_count?: number;
    views_count: number;
    submitter_name?: string;
    submitter_phone?: string;
    user?: User;
    category?: Category;
    district?: District;
    representative?: Representative;
    replies?: ComplaintReply[];
    created_at: string;
    updated_at: string;
};

export type PaginatedData<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
    links: { url: string | null; label: string; active: boolean }[];
};

export type Flash = {
    success?: string;
    error?: string;
};
