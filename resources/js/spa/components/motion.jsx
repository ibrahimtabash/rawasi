import { Fragment, useEffect, useRef } from 'react';
import {
    animate,
    motion,
    useInView,
    useMotionValue,
    useReducedMotion,
    useScroll,
    useSpring,
    useTransform,
} from 'motion/react';

export const ease = [0.22, 0.8, 0.24, 1];

/* Fade + rise into view once. */
export function Reveal({ as = 'div', delay = 0, y = 32, className, children, ...rest }) {
    const Tag = motion[as];
    return (
        <Tag
            className={className}
            initial={{ opacity: 0, y }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true, margin: '0px 0px -80px 0px' }}
            transition={{ duration: 0.9, ease, delay }}
            {...rest}
        >
            {children}
        </Tag>
    );
}

/* Parent that staggers its <StaggerItem> children when scrolled into view. */
export function Stagger({ as = 'div', className, children, gap = 0.09, delay = 0, ...rest }) {
    const Tag = motion[as];
    return (
        <Tag
            className={className}
            initial="hidden"
            whileInView="show"
            viewport={{ once: true, margin: '0px 0px -60px 0px' }}
            variants={{ hidden: {}, show: { transition: { staggerChildren: gap, delayChildren: delay } } }}
            {...rest}
        >
            {children}
        </Tag>
    );
}

export const itemVariants = {
    hidden: { opacity: 0, y: 36, scale: 0.98 },
    show: { opacity: 1, y: 0, scale: 1, transition: { duration: 0.8, ease } },
};

export function StaggerItem({ as = 'div', className, children, ...rest }) {
    const Tag = motion[as];
    return (
        <Tag className={className} variants={itemVariants} {...rest}>
            {children}
        </Tag>
    );
}

/*
 * Masked line-by-line / word-by-word headline reveal.
 * Accepts the lang strings that contain <br> and <em>.
 */
export function SplitTitle({ as = 'h1', html, className, delay = 0, inView = false }) {
    const Tag = motion[as];
    const lines = String(html).split(/<br\s*\/?>/i);

    const container = {
        hidden: {},
        show: { transition: { staggerChildren: 0.06, delayChildren: delay } },
    };
    const word = {
        hidden: { y: '110%', rotate: 2 },
        show: { y: '0%', rotate: 0, transition: { duration: 1, ease } },
    };

    const trigger = inView
        ? { whileInView: 'show', viewport: { once: true } }
        : { animate: 'show' };

    return (
        <Tag className={className} initial="hidden" variants={container} {...trigger}>
            {lines.map((line, lineIndex) => {
                const emphasised = /<em>/i.test(line);
                const words = line.replace(/<\/?em>/gi, '').trim().split(/\s+/).filter(Boolean);
                const Wrapper = emphasised ? 'em' : 'span';
                return (
                    <Wrapper key={lineIndex} className="split-line">
                        {words.map((text, index) => (
                            <Fragment key={index}>
                                <span className="split-mask">
                                    <motion.span className="split-word" variants={word}>{text}</motion.span>
                                </span>
                                {index < words.length - 1 ? ' ' : null}
                            </Fragment>
                        ))}
                    </Wrapper>
                );
            })}
        </Tag>
    );
}

/* Animated number that counts up the first time it is visible. */
export function Counter({ to, suffix = '' }) {
    const ref = useRef(null);
    const inView = useInView(ref, { once: true, margin: '0px 0px -40px 0px' });
    const reduce = useReducedMotion();

    useEffect(() => {
        if (!inView || !ref.current) return;
        if (reduce) {
            ref.current.textContent = `${to}${suffix}`;
            return;
        }
        const controls = animate(0, to, {
            duration: 2,
            ease,
            onUpdate: (value) => {
                if (ref.current) ref.current.textContent = `${Math.round(value)}${suffix}`;
            },
        });
        return () => controls.stop();
    }, [inView, to, suffix, reduce]);

    return <b ref={ref}>{`0${suffix}`}</b>;
}

/* Element that drifts toward the cursor — used on primary calls to action. */
export function Magnetic({ children, strength = 0.3, className }) {
    const ref = useRef(null);
    const x = useSpring(0, { stiffness: 220, damping: 18, mass: 0.4 });
    const y = useSpring(0, { stiffness: 220, damping: 18, mass: 0.4 });

    const onMove = (event) => {
        const rect = ref.current.getBoundingClientRect();
        x.set((event.clientX - rect.left - rect.width / 2) * strength);
        y.set((event.clientY - rect.top - rect.height / 2) * strength);
    };
    const reset = () => {
        x.set(0);
        y.set(0);
    };

    return (
        <motion.span ref={ref} className={`magnetic ${className ?? ''}`} style={{ x, y }} onPointerMove={onMove} onPointerLeave={reset}>
            {children}
        </motion.span>
    );
}

/* Card that tilts in 3D following the pointer. */
export function Tilt({ as = 'article', className, children, max = 7, ...rest }) {
    const Tag = motion[as];
    const px = useMotionValue(0.5);
    const py = useMotionValue(0.5);
    const rotateX = useSpring(useTransform(py, [0, 1], [max, -max]), { stiffness: 180, damping: 20 });
    const rotateY = useSpring(useTransform(px, [0, 1], [-max, max]), { stiffness: 180, damping: 20 });
    const glareX = useTransform(px, [0, 1], ['0%', '100%']);
    const glareY = useTransform(py, [0, 1], ['0%', '100%']);

    const onMove = (event) => {
        if (event.pointerType !== 'mouse') return;
        const rect = event.currentTarget.getBoundingClientRect();
        px.set((event.clientX - rect.left) / rect.width);
        py.set((event.clientY - rect.top) / rect.height);
    };
    const reset = () => {
        px.set(0.5);
        py.set(0.5);
    };

    return (
        <Tag
            className={`tilt ${className ?? ''}`}
            style={{ rotateX, rotateY, transformPerspective: 1000, '--gx': glareX, '--gy': glareY }}
            onPointerMove={onMove}
            onPointerLeave={reset}
            {...rest}
        >
            {children}
        </Tag>
    );
}

/* Rounded photo with inner parallax drift while scrolling. */
export function MediaFrame({ src, alt, crop = 1, ratio, className }) {
    const ref = useRef(null);
    const { scrollYProgress } = useScroll({ target: ref, offset: ['start end', 'end start'] });
    const y = useTransform(scrollYProgress, [0, 1], ['-7%', '7%']);

    return (
        <motion.div
            ref={ref}
            className={`media-frame ${className ?? ''}`}
            style={{ '--crop': crop, ...(ratio ? { '--ratio': ratio } : {}) }}
            initial={{ clipPath: 'inset(12% 12% 12% 12% round 28px)', opacity: 0 }}
            whileInView={{ clipPath: 'inset(0% 0% 0% 0% round 28px)', opacity: 1 }}
            viewport={{ once: true, margin: '0px 0px -80px 0px' }}
            transition={{ duration: 1.2, ease }}
        >
            <motion.div className="media-parallax" style={{ y }}>
                <img src={src} alt={alt} loading="lazy" />
            </motion.div>
        </motion.div>
    );
}

/* Infinite horizontal ticker. */
export function Marquee({ items, rtl }) {
    const row = [...items, ...items];
    return (
        <div className="marquee" aria-hidden="true">
            <motion.div
                className="marquee-track"
                animate={{ x: rtl ? ['-50%', '0%'] : ['0%', '-50%'] }}
                transition={{ duration: 38, ease: 'linear', repeat: Infinity }}
            >
                {row.map((item, index) => (
                    <span key={index} className="marquee-item">
                        {item}
                        <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M12 3c.6 4.6 3.4 7.4 8 8-4.6.6-7.4 3.4-8 8-.6-4.6-3.4-7.4-8-8 4.6-.6 7.4-3.4 8-8Z" /></svg>
                    </span>
                ))}
            </motion.div>
        </div>
    );
}
