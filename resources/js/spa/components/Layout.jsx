import { useEffect } from 'react';
import { usePage } from '@inertiajs/react';
import { AnimatePresence, MotionConfig, motion, useScroll, useSpring } from 'motion/react';
import Header from './Header';
import Footer from './Footer';
import { ease } from './motion';
import { pathOf, useT } from '../lib/i18n';

const curtain = {
    initial: { scaleY: 1, originY: 0 },
    enter: { scaleY: 0, originY: 0, transition: { duration: 0.75, ease, delay: 0.15 } },
    exit: { scaleY: 1, originY: 1, transition: { duration: 0.5, ease } },
};

const curtainMark = {
    initial: { opacity: 1, scale: 1 },
    enter: { opacity: 0, scale: 0.9, transition: { duration: 0.3 } },
    exit: { opacity: 1, scale: 1, transition: { duration: 0.3, delay: 0.25 } },
};

const content = {
    initial: { opacity: 0, y: 30 },
    enter: { opacity: 1, y: 0, transition: { duration: 0.8, ease, delay: 0.35 } },
    exit: { opacity: 0, y: -20, transition: { duration: 0.35, ease } },
};

export default function Layout({ children }) {
    const { url, props } = usePage();
    const t = useT();
    const path = pathOf(url);
    const { scrollYProgress } = useScroll();
    const progress = useSpring(scrollYProgress, { stiffness: 140, damping: 30, restDelta: 0.001 });

    // Keep <html> attributes in sync after client-side navigation.
    useEffect(() => {
        document.documentElement.lang = props.locale;
        document.documentElement.dir = props.dir;
    }, [props.locale, props.dir]);

    return (
        <MotionConfig reducedMotion="user">
            <a className="skip-link" href="#main">{t('marketing.skip_to_content')}</a>
            <motion.div className="scroll-progress" style={{ scaleX: progress }} />
            <Header />

            <AnimatePresence mode="wait" initial onExitComplete={() => window.scrollTo({ top: 0, behavior: 'instant' })}>
                <motion.div key={path} initial="initial" animate="enter" exit="exit">
                    <motion.div className="page-curtain" variants={curtain} aria-hidden="true">
                        <motion.img src="/assets/images/rawasi-mark.svg" alt="" variants={curtainMark} />
                    </motion.div>
                    <motion.main id="main" variants={content}>
                        {children}
                    </motion.main>
                </motion.div>
            </AnimatePresence>

            <Footer />
        </MotionConfig>
    );
}
