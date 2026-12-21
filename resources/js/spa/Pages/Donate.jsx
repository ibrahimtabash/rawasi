import { useForm, usePage } from '@inertiajs/react';
import { AnimatePresence, motion } from 'motion/react';
import Icon from '../components/Icon';
import PageHero from '../components/PageHero';
import { Field, SubmitButton, SuccessAlert } from '../components/Form';
import { ease, Reveal, SplitTitle, Stagger, StaggerItem } from '../components/motion';
import { useLocale, useT } from '../lib/i18n';

const amounts = ['25', '50', '100', 'custom'];
const impact = [['flask', 'technical'], ['handshake', 'partnership'], ['chart', 'funding']];

export default function Donate() {
    const t = useT();
    const { routes } = useLocale();
    const { flash } = usePage().props;
    const form = useForm({ amount: '50', custom_amount: '', name: '', email: '', message: '' });

    const submit = (event) => {
        event.preventDefault();
        form.post(routes.donateSubmit, {
            preserveScroll: true,
            onSuccess: () => form.reset(),
        });
    };

    const bind = (name) => ({
        name,
        value: form.data[name],
        onChange: (event) => form.setData(name, event.target.value),
        'aria-invalid': form.errors[name] ? 'true' : undefined,
    });

    return (
        <>
            <PageHero
                image="/assets/images/rawasi-hero4.jpeg"
                eyebrow={t('donate.eyebrow')}
                crumb={t('home.hero_donate_button')}
                pageTitle={t('donate.title')}
                title={t('donate.title')}
                description={t('donate.description')}
            />

            <section className="section">
                <div className="container donate-grid">
                    <div className="split-copy">
                        <Reveal as="span" className="eyebrow leaf">{t('marketing.site_name')}</Reveal>
                        <SplitTitle as="h2" className="title" html={t('donate.impact_title')} inView />
                        <Reveal as="p" className="lead" delay={0.1}>{t('donate.impact_text')}</Reveal>
                        <Stagger as="ul" className="impact-list" delay={0.2}>
                            {impact.map(([icon, key]) => (
                                <StaggerItem as="li" key={key}>
                                    <span className="card-icon"><Icon name={icon} size={22} /></span>
                                    <div><b>{t(`support.options.${key}.title`)}</b><span>{t(`support.options.${key}.description`)}</span></div>
                                </StaggerItem>
                            ))}
                        </Stagger>
                    </div>

                    <motion.form
                        className="form-card"
                        onSubmit={submit}
                        noValidate
                        initial={{ opacity: 0, y: 50 }}
                        whileInView={{ opacity: 1, y: 0 }}
                        viewport={{ once: true }}
                        transition={{ duration: 1, ease, delay: 0.15 }}
                    >
                        <SuccessAlert message={flash?.success} />

                        <fieldset className="amounts">
                            <legend>{t('donate.amount_label')}</legend>
                            {amounts.map((amount) => (
                                <label key={amount}>
                                    <input
                                        type="radio"
                                        name="amount"
                                        value={amount}
                                        checked={form.data.amount === amount}
                                        onChange={() => form.setData('amount', amount)}
                                    />
                                    <span>
                                        {form.data.amount === amount && (
                                            <motion.i layoutId="amount-pill" className="amount-pill" transition={{ type: 'spring', stiffness: 400, damping: 32 }} />
                                        )}
                                        <em>{amount === 'custom' ? t('donate.custom_amount') : <bdi dir="ltr">${amount}</bdi>}</em>
                                    </span>
                                </label>
                            ))}
                        </fieldset>
                        {form.errors.amount && <small className="field-error">{form.errors.amount}</small>}

                        <AnimatePresence initial={false}>
                            {form.data.amount === 'custom' && (
                                <motion.div
                                    initial={{ opacity: 0, height: 0 }}
                                    animate={{ opacity: 1, height: 'auto' }}
                                    exit={{ opacity: 0, height: 0 }}
                                    transition={{ duration: 0.4, ease }}
                                    style={{ overflow: 'hidden' }}
                                >
                                    <Field label={`${t('donate.custom_amount')} (${t('donate.currency')})`} error={form.errors.custom_amount}>
                                        <input type="number" min="1" step="1" dir="ltr" placeholder={t('donate.custom_placeholder')} autoFocus {...bind('custom_amount')} />
                                    </Field>
                                </motion.div>
                            )}
                        </AnimatePresence>

                        <Field label={t('donate.name_label')} error={form.errors.name}>
                            <input type="text" autoComplete="name" required {...bind('name')} />
                        </Field>
                        <Field label={t('donate.email_label')} error={form.errors.email}>
                            <input type="email" dir="ltr" autoComplete="email" required {...bind('email')} />
                        </Field>
                        <Field label={t('donate.message_label')} error={form.errors.message}>
                            <textarea rows={3} {...bind('message')} />
                        </Field>

                        <SubmitButton className="btn btn-leaf btn-block" processing={form.processing}>
                            <Icon name="heart" size={18} /> {t('donate.submit')}
                        </SubmitButton>
                        <p className="form-note"><Icon name="shield" size={18} /> {t('donate.secure_note')}</p>
                    </motion.form>
                </div>
            </section>
        </>
    );
}
