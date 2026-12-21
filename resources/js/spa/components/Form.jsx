import { AnimatePresence, motion } from 'motion/react';
import { ease } from './motion';

export function Field({ label, error, children }) {
    return (
        <label className="field">
            <span>{label}</span>
            {children}
            <AnimatePresence>
                {error && (
                    <motion.small
                        className="field-error"
                        initial={{ opacity: 0, y: -6, height: 0 }}
                        animate={{ opacity: 1, y: 0, height: 'auto' }}
                        exit={{ opacity: 0, y: -6, height: 0 }}
                        transition={{ duration: 0.3 }}
                    >
                        {error}
                    </motion.small>
                )}
            </AnimatePresence>
        </label>
    );
}

/** Success banner with a self-drawing check mark. */
export function SuccessAlert({ message }) {
    return (
        <AnimatePresence>
            {message && (
                <motion.div
                    className="alert alert-success"
                    role="status"
                    initial={{ opacity: 0, y: -14, scale: 0.97 }}
                    animate={{ opacity: 1, y: 0, scale: 1 }}
                    exit={{ opacity: 0 }}
                    transition={{ duration: 0.6, ease }}
                >
                    <svg className="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                        <motion.circle cx="12" cy="12" r="9.5" initial={{ pathLength: 0 }} animate={{ pathLength: 1 }} transition={{ duration: 0.6, ease }} />
                        <motion.path d="m7.5 12.5 3 3 6-6.5" initial={{ pathLength: 0 }} animate={{ pathLength: 1 }} transition={{ duration: 0.4, ease, delay: 0.5 }} />
                    </svg>
                    {message}
                </motion.div>
            )}
        </AnimatePresence>
    );
}

export function SubmitButton({ processing, className, children }) {
    return (
        <motion.button className={className} type="submit" disabled={processing} whileTap={{ scale: 0.97 }}>
            {processing ? <span className="spinner" aria-hidden="true" /> : null}
            {children}
        </motion.button>
    );
}
