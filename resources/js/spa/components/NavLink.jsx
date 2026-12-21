import { Link } from '@inertiajs/react';

/**
 * Inertia link that keeps the scroll position during the exit animation;
 * the layout scrolls to the top once the old page has left.
 */
export default function NavLink({ preserveScroll = true, ...props }) {
    return <Link preserveScroll={preserveScroll} {...props} />;
}
