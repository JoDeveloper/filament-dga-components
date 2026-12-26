import React from 'react'
import {createRoot} from 'react-dom/client'
import * as D from '@dev-dga/react'
const text = document.documentElement.lang === 'ar' ? 'طلب جديد' : 'New request'
createRoot(document.querySelector('main')).render(<D.DgaProvider dir={document.documentElement.dir} mode={document.documentElement.dataset.theme}>
    <section id="button"><D.Button>{text}</D.Button></section>
    <section id="tag"><D.Tag>{text}</D.Tag></section>
    <section id="text-input"><D.TextInput label={text}/></section>
    <section id="select"><D.Select label={text} placeholder={text}><D.SelectItem value="1">{text}</D.SelectItem></D.Select></section>
    <section id="accordion"><D.Accordion type="single" collapsible><D.AccordionItem value="0"><D.AccordionTrigger>{text}</D.AccordionTrigger><D.AccordionContent>{text}</D.AccordionContent></D.AccordionItem></D.Accordion></section>
    <section id="modal"><D.Modal><D.ModalTrigger asChild><D.Button>{text}</D.Button></D.ModalTrigger><D.ModalContent><D.ModalHeader><D.ModalTitle>{text}</D.ModalTitle></D.ModalHeader><D.ModalBody>{text}</D.ModalBody></D.ModalContent></D.Modal></section>
    <section id="table"><D.Table aria-label={text}><D.TableHeader><D.TableRow><D.TableHead>{text}</D.TableHead></D.TableRow></D.TableHeader><D.TableBody><D.TableRow><D.TableCell>{text}</D.TableCell></D.TableRow></D.TableBody><D.TableCaption>{text}</D.TableCaption></D.Table></section>
    <section id="logo-placeholder"><D.LogoPlaceholder label={text}/></section>
    <section id="disabled"><D.Button disabled>{text}</D.Button></section>
    <section id="loading"><D.Button loading>{text}</D.Button></section>
    <section id="error"><D.TextInput label={text} errorMessage={text}/></section>
    <section id="readonly"><D.TextInput label={text} value={text} readOnly/></section>
    <section id="selected"><D.Checkbox label={text} defaultChecked /></section>
    <section id="success"><D.InlineAlert type="success" title={text}>{text}</D.InlineAlert></section>
    <section id="empty"><D.EmptyState title={text}/></section>
    <section id="expanded"><D.Accordion type="single" defaultValue="one" collapsible><D.AccordionItem value="one"><D.AccordionTrigger>{text}</D.AccordionTrigger><D.AccordionContent>{text}</D.AccordionContent></D.AccordionItem></D.Accordion></section>
</D.DgaProvider>)
