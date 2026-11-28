import type { FormField } from '@/types';

const NEXT_STATUSES: Record<string, string[]> = {
  for_approval: ['approved', 'rejected'],
  approved: ['rejected'],
  rejected: ['approved'],
};

const label = (value: string) =>
  value.charAt(0).toUpperCase() + value.slice(1).replaceAll('_', ' ');

export const getNationalStatusFields = (
  current: string | null,
): FormField[] => [
  {
    type: 'select',
    name: 'national_status',
    label: 'New National Status',
    placeholder: 'Select new status',
    required: true,
    options: (NEXT_STATUSES[current ?? ''] ?? []).map((value) => ({
      label: label(value),
      value,
    })),
  },
  {
    type: 'textarea',
    name: 'national_reject_reason',
    label: 'Rejection Reason',
    placeholder: 'Explain why this product is rejected',
    required: true,
    maxlength: 500,
    visibleWhen: (form) => form.national_status === 'rejected',
  },
];
