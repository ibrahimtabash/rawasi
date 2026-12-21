const paths = {
    arrow: <><path d="M5 12h14" /><path d="m13 6 6 6-6 6" /></>,
    leaf: <><path d="M20.8 3.2C13.2 3.5 7.3 6.1 5 10.7c-1.5 3-.8 6.5 1.7 8.6 2.2 1.9 5.6 2.1 8 .4 3.7-2.6 5.5-8.4 6.1-16.5Z" /><path d="M3 21c3.5-5.8 7.8-9 13.4-11.3" /></>,
    recycle: <><path d="M20 11a8 8 0 0 0-14.6-4.5L4 8" /><path d="M4 3.5V8h4.5" /><path d="M4 13a8 8 0 0 0 14.6 4.5L20 16" /><path d="M20 20.5V16h-4.5" /></>,
    coins: <><circle cx="9" cy="9" r="6" /><path d="M15.4 9.6A6 6 0 1 1 9.6 15.4" /><path d="M9 6.5v5M7 8.5h3.2a1 1 0 0 1 0 2H7.8a1 1 0 0 0 0 2H11" /></>,
    block: <><rect x="3" y="5" width="18" height="14" rx="1.5" /><path d="M3 12h18M9 5v7M15 12v7" /></>,
    wall: <><path d="M4 4h16v16H4z" /><path d="M4 9h16M4 15h16M10 4v5M15 9v6M8 15v5M16 15v5" /></>,
    trowel: <><path d="m14 3 7 7-6.5 2.5L11.5 9.5Z" /><path d="m11.5 9.5-8 8a1.8 1.8 0 0 0 2.5 2.5l8-8" /></>,
    stone: <><path d="M4 20h16" /><path d="M7 20V9a5 5 0 0 1 10 0v11" /><path d="M10 13h4" /></>,
    home: <><path d="m3 11 9-7 9 7" /><path d="M5 9.5V20h14V9.5" /><path d="M10 20v-6h4v6" /></>,
    tent: <><path d="M12 4 2.5 20h19Z" /><path d="M12 4v16" /><path d="m12 20-3.5-6M12 20l3.5-6" /></>,
    check: <path d="m5 12.5 4.5 4.5L19 7.5" />,
    phone: <path d="M5 3.5h3.2l1.6 4.4-2.2 1.4a11 11 0 0 0 7.1 7.1l1.4-2.2 4.4 1.6V19a1.5 1.5 0 0 1-1.6 1.5A16.5 16.5 0 0 1 3.5 5.1 1.5 1.5 0 0 1 5 3.5Z" />,
    mail: <><rect x="3" y="5" width="18" height="14" rx="2" /><path d="m4 7 8 6 8-6" /></>,
    pin: <><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z" /><circle cx="12" cy="9.5" r="2.5" /></>,
    shield: <><path d="M12 3 4.5 6v5.5c0 4.5 3.2 8.2 7.5 9.5 4.3-1.3 7.5-5 7.5-9.5V6Z" /><path d="m8.8 12 2.2 2.2 4.2-4.4" /></>,
    heart: <path d="M12 20s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.2a4.3 4.3 0 0 1 7.5 2.6C19.5 15.4 12 20 12 20Z" />,
    users: <><circle cx="9" cy="8" r="3.5" /><path d="M2.5 20a6.5 6.5 0 0 1 13 0" /><path d="M16 4.6a3.5 3.5 0 0 1 0 6.8M18.5 14.2a6.5 6.5 0 0 1 3 5.8" /></>,
    flask: <><path d="M9 3h6M10 3v6L4.5 18.5A1.7 1.7 0 0 0 6 21h12a1.7 1.7 0 0 0 1.5-2.5L14 9V3" /><path d="M7 15h10" /></>,
    handshake: <><path d="m11 17 2 2a1.4 1.4 0 0 0 2-2" /><path d="m14 14 2.5 2.5a1.4 1.4 0 0 0 2-2l-3.9-3.9a2.8 2.8 0 0 0-4 0l-.9.9a1.4 1.4 0 0 1-2-2l2.8-2.8a5 5 0 0 1 5.8-.9l.5.2a3 3 0 0 0 2 .3L21 6" /><path d="m21 15-1 1" /><path d="m3 6 2.1.6a3 3 0 0 0 2-.3L8 6" /><path d="M3 15l5.5 5.5a1.4 1.4 0 0 0 2-2" /></>,
    chart: <><path d="M3 20h18" /><path d="M6 16v-4M11 16V8M16 16v-6M20 5l-5 4-4-2-5 4" /></>,
    drop: <path d="M12 3s6.5 7 6.5 11.5a6.5 6.5 0 0 1-13 0C5.5 10 12 3 12 3Z" />,
    box: <><path d="m12 3 8.5 4.5v9L12 21l-8.5-4.5v-9Z" /><path d="m3.5 7.5 8.5 4.5 8.5-4.5M12 12v9" /></>,
    mix: <><path d="M4 8h16l-1.5 11a2 2 0 0 1-2 1.7h-9a2 2 0 0 1-2-1.7Z" /><path d="M9 4.5c1 1 1 2 0 3M14 4.5c1 1 1 2 0 3" /></>,
    sparkle: <path d="M12 3c.6 4.6 3.4 7.4 8 8-4.6.6-7.4 3.4-8 8-.6-4.6-3.4-7.4-8-8 4.6-.6 7.4-3.4 8-8Z" />,
    info: <><circle cx="12" cy="12" r="9" /><path d="M12 11v5M12 8h.01" /></>,
    quote: <path d="M9.5 7C6 8 4 10.6 4 14v3h6v-6H6.6c.3-1.6 1.4-2.8 3.4-3.4ZM19.5 7c-3.5 1-5.5 3.6-5.5 7v3h6v-6h-3.4c.3-1.6 1.4-2.8 3.4-3.4Z" />,
    globe: <><circle cx="12" cy="12" r="9" /><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18" /></>,
    menu: <path d="M4 7h16M4 12h16M4 17h10" />,
    close: <path d="m6 6 12 12M18 6 6 18" />,
};

export default function Icon({ name, size = 24, className = '', flip = false, ...rest }) {
    return (
        <svg
            className={`icon${flip ? ' icon-flip' : ''}${className ? ` ${className}` : ''}`}
            width={size}
            height={size}
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            strokeWidth="1.7"
            strokeLinecap="round"
            strokeLinejoin="round"
            aria-hidden="true"
            {...rest}
        >
            {paths[name]}
        </svg>
    );
}
