import React from 'react'
import {createRoot} from 'react-dom/client'
import * as D from '@dev-dga/react'

const {dir,lang,dataset}=document.documentElement
const labels=window.spec.labels
function Example({slug,props:p}) {
    const {items=[],label,slot,title,trigger,options={},value}=p
    const R=D[window.spec.names[slug]]
    const choices=C=>Object.entries(options).map(([v,name])=><C value={v} key={v}>{name}</C>)
    switch(slug){
    case 'accordion': return <D.Accordion type="single" collapsible>{items.map(i=><D.AccordionItem key={i.value} value={i.value}><D.AccordionTrigger>{i.label}</D.AccordionTrigger><D.AccordionContent>{i.content}</D.AccordionContent></D.AccordionItem>)}</D.Accordion>
    case 'aspect-ratio': return <R ratio={p.ratio}>{slot}</R>
    case 'avatar': return <R status={p.status} statusLabel={p.statusLabel}><D.AvatarFallback>{p.fallback}</D.AvatarFallback></R>
    case 'breadcrumb': return <R><D.BreadcrumbList><D.BreadcrumbItem><D.BreadcrumbLink href="#records">{items[0].label}</D.BreadcrumbLink></D.BreadcrumbItem><D.BreadcrumbSeparator/><D.BreadcrumbItem><D.BreadcrumbPage>{items[1].label}</D.BreadcrumbPage></D.BreadcrumbItem></D.BreadcrumbList></R>
    case 'button': case 'tag': case 'chip': case 'toggle': return <R>{label}</R>
    case 'card': return <R><D.CardHeader><D.CardTitle>{p.heading}</D.CardTitle></D.CardHeader><D.CardContent>{slot}</D.CardContent></R>
    case 'carousel': return <R controls="both" aria-label={labels.slide}><D.CarouselViewport>{items.map((v,i)=><D.CarouselSlide key={i}>{v}</D.CarouselSlide>)}</D.CarouselViewport><D.CarouselPrevious/><D.CarouselNext/><D.CarouselDots/></R>
    case 'charts': return <D.BarChart title={title} categories={p.data.map(i=>i.label)} series={[{label:title,data:p.data.map(i=>i.value)}]}/>
    case 'code-snippet': return <R languages={[{value:'code',label:'Code',code:p.code}]}/>
    case 'collapsible': return <R><D.CollapsibleTrigger>{trigger}</D.CollapsibleTrigger><D.CollapsibleContent>{slot}</D.CollapsibleContent></R>
    case 'command': return <R label={labels.search}><D.CommandInput placeholder={labels.search}/><D.CommandList>{items.map(i=>i.items?<D.CommandGroup key={i.label} heading={i.label}><D.CommandItem>{i.items[0].label}</D.CommandItem></D.CommandGroup>:<D.CommandItem key={i.label}>{i.label}</D.CommandItem>)}</D.CommandList></R>
    case 'content-switcher': return <R aria-label={label} defaultValue={p.defaultValue}>{choices(D.ContentSwitcherItem)}</R>
    case 'date-picker': return <R label={label} defaultValue={new Date(value+'T12:00:00')}/>
    case 'date-range-picker': return <R label={label} defaultValue={{start:new Date(value.from+'T12:00:00'),end:new Date(value.to+'T12:00:00')}}/>
    case 'description-list': return <R>{Object.entries(items).map(([k,v])=><D.DescriptionItem key={k}><D.DescriptionTerm>{k}</D.DescriptionTerm><D.DescriptionDetails>{v}</D.DescriptionDetails></D.DescriptionItem>)}</R>
    case 'dga-provider': return <R dir={dir} mode={dataset.theme}>{slot}</R>
    case 'digital-stamp': return <R statement={p.statement} triggerLabel={labels.verify_action}/>
    case 'divider': return <R>{slot}</R>
    case 'drawer': case 'modal': case 'popover': case 'tooltip': case 'slideout-menu': case 'dropdown-menu': {
        const Trigger=D[R.name+'Trigger'] || D[window.spec.names[slug]+'Trigger']
        const Content=D[window.spec.names[slug]+'Content']
        return <R><Trigger asChild><D.Button variant={['popover','tooltip'].includes(slug)?'secondary':'primary'}>{trigger||labels.menu}</D.Button></Trigger><Content>{slot}</Content></R>
    }
    case 'dropdown':case 'select': return <R label={label} required placeholder={labels.choose}>{choices(slug==='select'?D.SelectItem:D.DropdownItem)}</R>
    case 'field': return <R required><D.FieldLabel>{label}</D.FieldLabel><D.FieldControl><input type="text"/></D.FieldControl><D.FieldHelper>{p.helperText}</D.FieldHelper></R>
    case 'file-upload': return <R label={label} title={labels.drop} buttonLabel={labels.browse} multiple/>
    case 'filtration': return <R><D.FiltrationTrigger>{labels.filter}</D.FiltrationTrigger><D.FiltrationPanel aria-label={label}><D.FiltrationSection label={label}><D.FiltrationCheckboxFilter options={Object.entries(options).map(([value,label])=>({value,label}))} /></D.FiltrationSection></D.FiltrationPanel></R>
    case 'floating-button': return <R icon={<svg viewBox="0 0 24 24" width="1em" height="1em" stroke="currentColor" strokeWidth="3" fill="none" strokeLinecap="round" strokeLinejoin="round"><path d="M12 5v14"/><path d="M5 12h14"/></svg>}>{label}</R>
    case 'footer': return <R><D.FooterNav><D.FooterColumn><D.FooterGroup label={items[0].label}><D.FooterLinks>{items[0].items.map(i=><D.FooterLink key={i.href} href={i.href}>{i.label}</D.FooterLink>)}</D.FooterLinks></D.FooterGroup></D.FooterColumn></D.FooterNav><D.FooterLegal><D.FooterLegalInfo><D.FooterCaption>{p.caption}</D.FooterCaption></D.FooterLegalInfo></D.FooterLegal></R>
    case 'header': return <R><D.HeaderMenuButton aria-label={labels.menu}/><D.HeaderBrand href="/"><D.LogoPlaceholder label={title}/></D.HeaderBrand><D.HeaderNav>{items.map(i=><D.HeaderMenuItem key={i.href} selected={i.active}>{i.label}</D.HeaderMenuItem>)}</D.HeaderNav><D.HeaderActions/></R>
    case 'inline-alert': return <R title={title} type={p.type}>{slot}</R>
    case 'link': return <R href={p.href}>{label}</R>
    case 'list': return <R>{items.map(i=><D.ListItem key={i}>{i}</D.ListItem>)}</R>
    case 'menubar': return <R>{items.map(i=><D.MenubarMenu key={i.label}><D.MenubarTrigger>{i.label}</D.MenubarTrigger><D.MenubarContent><D.MenubarItem>{i.items[0].label}</D.MenubarItem></D.MenubarContent></D.MenubarMenu>)}</R>
    case 'notification': return <R lead={title} type={p.type}>{slot}</R>
    case 'notification-toast': return <D.NotificationToast containerized duration={0}/>
    case 'pagination': return <R><D.PaginationContent>{['prev',1,2,3,4,'jump',8,'next'].map(i=><D.PaginationItem key={i}>{i==='prev'?<D.PaginationPrevious/>:i==='next'?<D.PaginationNext/>:i==='jump'?<D.PaginationOverflow pages={[5,6,7]} label={labels.more}/>:<D.PaginationLink href="#" isActive={i===3}>{i}</D.PaginationLink>}</D.PaginationItem>)}</D.PaginationContent></R>
    case 'progress-indicator': return <R>{items.map((t,i)=><D.Step key={t} state={['completed','current','upcoming'][i]}><D.StepIndicator step={i+1}/><D.StepContent><D.StepTitle>{t}</D.StepTitle></D.StepContent></D.Step>)}</R>
    case 'quote': return <R author={p.author}>{slot}</R>
    case 'radio': return <D.RadioGroup label={label} required>{Object.entries(options).map(([value,label])=><D.Radio key={value} value={value} label={label}/>)}</D.RadioGroup>
    case 'scroll-area': return <R style={{height:p.height}} aria-label={label}>{slot}</R>
    case 'search-box': return <R {...p} voiceSearch={false}/>
    case 'second-nav-header': return <R><D.SecondNavHeaderItems>{items.map(i=><D.SecondNavHeaderItem key={i.href}>{i.label}</D.SecondNavHeaderItem>)}</D.SecondNavHeaderItems></R>
    case 'sidebar': return <D.SidebarProvider><D.Sidebar><D.SidebarHeader>{title}</D.SidebarHeader><D.SidebarContent><D.SidebarMenu>{items.map(i=><D.SidebarMenuItem key={i.href}><D.SidebarMenuButton asChild isActive={i.active}><a href={i.href}><span>{i.label}</span></a></D.SidebarMenuButton></D.SidebarMenuItem>)}</D.SidebarMenu></D.SidebarContent></D.Sidebar><D.SidebarInset><D.SidebarTrigger/></D.SidebarInset></D.SidebarProvider>
    case 'slider': return <R label={label} value={[value]} showValue/>
    case 'status-tag': return <R tone={p.tone}>{slot}</R>
    case 'structured-list': case 'table': {
        const part=suffix=>D[window.spec.names[slug]+suffix]
        const Header=part('Header'),Body=part('Body'),Row=part('Row'),Head=part('Head'),Cell=part('Cell')
        return <R aria-label={p.caption} {...(slug==='structured-list'?{selectable:true}:{})}><Header><Row>{Object.entries(p.columns).map(([k,v])=><Head key={k} {...(slug==='table'&&k==='id'?{sortable:true}:{})}>{v.label||v}</Head>)}</Row></Header><Body>{p.rows.map(r=><Row key={r.id}>{Object.keys(p.columns).map(k=><Cell key={k}>{k==='id' && slug==='table'?<input type="checkbox"/>:null}{r[k]}</Cell>)}</Row>)}</Body><D.TableCaption>{p.caption}</D.TableCaption></R>
    }
    case 'tabs': return <R defaultValue={items[0].value}><D.TabsList>{items.map(i=><D.TabsTrigger key={i.value} value={i.value}>{i.label}</D.TabsTrigger>)}</D.TabsList>{items.map(i=><D.TabsContent key={i.value} value={i.value}>{i.content}</D.TabsContent>)}</R>
    case 'timeline': return <R>{items.map(i=><D.TimelineItem key={i.time}><D.TimelineMarker status={i.status}/><D.TimelineContent><D.TimelineTime>{i.time}</D.TimelineTime><D.TimelineTitle>{i.label}</D.TimelineTitle></D.TimelineContent></D.TimelineItem>)}</R>
    default:return <R {...p}/>
    }
}
const props=window.spec.props
createRoot(document.querySelector('main')).render(<D.DgaProvider dir={dir} mode={dataset.theme}>
    {Object.entries(props).map(([slug,p])=><section data-case={slug} key={slug}><Example slug={slug} props={p}/></section>)}
</D.DgaProvider>)
const toast=props['notification-toast']
D.toast.success(toast.title,{description:toast.slot,duration:0})
