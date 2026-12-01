import { BookOpen } from 'lucide-react';
import { cn } from '@/lib/utils';

interface LogoProps {
    size?: 'sm' | 'md' | 'lg' | 'xl' | number;
    className?: string;
    alt?: string;
}

export default function Logo({ size = 'md', className, alt = 'Library logo placeholder' }: LogoProps) {
    const sizes = { sm: 20, md: 22, lg: 24, xl: 32 };
    const pixelSize = typeof size === 'number' ? size : sizes[size];

    return (
        <BookOpen
            role="img"
            aria-label={alt}
            width={pixelSize}
            height={pixelSize}
            className={cn('h-auto w-auto', className)}
            style={{ maxWidth: pixelSize, maxHeight: pixelSize }}
        />
    );
}
