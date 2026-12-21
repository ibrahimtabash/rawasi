import { useForm, usePage } from '@inertiajs/react';
import { motion } from 'motion/react';
import Icon from '../components/Icon';
import PageHero from '../components/PageHero';
import { Field, SubmitButton, SuccessAlert } from '../components/Form';
import { ease, Reveal, SplitTitle, Stagger, StaggerItem } from '../components/motion';
import { useLocale, useT } from '../lib/i18n';

const subjects = ['product', 'partnership', 'support', 'general'];

export default function Contact({ subject }) {
    const t = useT();
    const { routes, contactInfo } = useLocale();
    const { flash } = usePage().props;
    const form = useForm({
        name: '',
        phone: '',
        email: '',
        subject: subjects.includes(subject) ? subject : 'product',
        message: '',
    });

    const submit = (event) => {
        event.preventDefault();
        form.post(routes.contactSubmit, {
            preserveScroll: true,
            onSuccess: () => form.reset('name', 'phone', 'email', 'message'),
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
                image="/assets/images/Contact/hero.png"
                eyebrow={t('contact.hero.eyebrow')}
                crumb={t('marketing.header.contact')}
                pageTitle={t('contact.page_title')}
                title={`${t('contact.hero.title_line_1')}<br>${t('contact.hero.title_line_2')}`}
                description={t('contact.hero.new_description')}
            />

            <section className="section">
                <div className="container contact-grid">
                    <div className="split-copy">
                        <Reveal as="span" className="eyebrow">{t('contact.info.eyebrow')}</Reveal>
                        <SplitTitle as="h2" className="title" html={t('contact.info.title')} inView />
                        <Reveal as="p" className="lead" delay={0.1}>{t('contact.info.description')}</Reveal>

                        <Stagger className="contact-list" delay={0.2}>
                            <StaggerItem as="a" className="contact-item" href={`tel:${contactInfo.phone}`} whileHover={{ x: 6 }}>
                                <span className="card-icon"><Icon name="phone" size={22} /></span>
                                <div><small>{t('contact.info.phone.label')}</small><b><bdi dir="ltr">{contactInfo.phone_display}</bdi></b></div>
                            </StaggerItem>
                            <StaggerItem as="a" className="contact-item" href={`mailto:${contactInfo.email}`} whileHover={{ x: 6 }}>
                                <span className="card-icon"><Icon name="mail" size={22} /></span>
                                <div><small>{t('contact.info.email.label')}</small><b><bdi dir="ltr">{contactInfo.email}</bdi></b></div>
                            </StaggerItem>
                            <StaggerItem className="contact-item">
                                <span className="card-icon"><Icon name="pin" size={22} /></span>
                                <div><small>{t('contact.info.location.label')}</small><b>{t('contact.info.location.value')}</b></div>
                            </StaggerItem>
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

                        <div className="field-row">
                            <Field label={t('contact.form.name')} error={form.errors.name}>
                                <input autoComplete="name" required {...bind('name')} />
                            </Field>
                            <Field label={t('contact.form.phone')} error={form.errors.phone}>
                                <input type="tel" dir="ltr" autoComplete="tel" required {...bind('phone')} />
                            </Field>
                        </div>

                        <Field label={t('contact.form.email')} error={form.errors.email}>
                            <input type="email" dir="ltr" autoComplete="email" required {...bind('email')} />
                        </Field>

                        <Field label={t('contact.form.subject.label')} error={form.errors.subject}>
                            <select {...bind('subject')}>
                                {subjects.map((option) => (
                                    <option key={option} value={option}>{t(`contact.form.subject.options.${option}`)}</option>
                                ))}
                            </select>
                        </Field>

                        <Field label={t('contact.form.message')} error={form.errors.message}>
                            <textarea rows={5} required {...bind('message')} />
                        </Field>

                        <SubmitButton className="btn btn-copper btn-block" processing={form.processing}>
                            {t('contact.form.submit')} <Icon name="arrow" size={18} flip />
                        </SubmitButton>
                    </motion.form>
                </div>
            </section>

            <section className="quote-band" style={{ '--hero-image': "url('/assets/images/Contact/side.png')" }}>
                <div className="container narrow">
                    <motion.div
                        initial={{ scale: 0, rotate: -30 }}
                        whileInView={{ scale: 1, rotate: 0 }}
                        viewport={{ once: true }}
                        transition={{ type: 'spring', stiffness: 200, damping: 14 }}
                    >
                        <Icon name="quote" size={48} />
                    </motion.div>
                    <SplitTitle as="blockquote" html={t('contact.quote.text')} inView delay={0.2} />
                </div>
            </section>
        </>
    );
}
