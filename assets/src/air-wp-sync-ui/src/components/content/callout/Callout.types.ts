export interface CalloutProps {
    children: React.ReactNode;
	icon?: React.ReactNode;
	bgColor: string;
	iconColor?: string;
	fontSize?: 'xs' | 'sm' | 'base' | 'lg' | 'xl'
}

export interface PrebuiltCalloutProps  {
	type: 'neutral' | 'info' | 'success' | 'warning' | 'error' | 'loading',
	children: React.ReactNode;
	icon?: React.ReactNode;
	iconColor?: string;
	fontSize?: 'xs' | 'sm' | 'base' | 'lg' | 'xl'
}
