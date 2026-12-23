"""Regenerar con python extract.py archivo.xlsx > forms.json (openpyxl)."""
import json, re, sys, openpyxl

book = openpyxl.load_workbook(sys.argv[1])
forms = []
for i, sheet in enumerate(book):
    def value(key):
        return sheet[key].value
    starts = [c.row for c in sheet['B'] if re.match(r'^\d+\.',str(c.value))]
    sections = []
    for n, start in enumerate(starts, 1):
        a = start+1
        end = starts[n]-2 if n<len(starts) else sheet.max_row
        groups = []
        def group(label=''):
            groups.append(dict(title=label, fields={}))
        def field(key, label):
            assert label
            groups[-1]['fields'][key] = label
        group()
        if i==7:
            for r in range(a,a+10):
                field(f'C{r}', value(f'B{r}'))
            last = starts[n] if n<len(starts) else sheet.max_row+1
            for r in range(a+1,last):
                if sheet[f'F{r}'].has_style:
                    group(f'Cliente {r-a}')
                    for col in 'EFGHI':
                        field(f'{col}{r}',value(f'{col}{a}'))
        elif n in (1,2,4,8,11,12):
            for r in range(a,end+1):
                label=value(f'B{r}')
                if label=='Código de nivel' or not label:
                    continue
                if label=='Modelo 70-20-10':
                    group(label)
                    continue
                field(f'C{r}', label)
                if n in (1,4):
                    field(f'F{r}',value(f'E{r}'))
                if value(f'F{r}')=='Preparación':
                    field(f'H{r}',value(f'F{r}'))
                if value(f'H{r}')=='#REF!':
                    field(f'H{r}',label+' · H'+str(r))
        elif n==3:
            field('B28',value('B26'))
        elif n==13:
            for col in 'BDF':
                group(value(f'{col}{a}'))
                for r in range(a+1,end+1):
                    field(f'{col}{r}',value(f'{col}{r}'))
        else:
            cols={5:'BCFHI',6:'CH',7:'BCEH',9:'CEF',10:'CDEFGHI',14:'BCDH'}[n]
            header=a+(n==10)
            for r in range(header+1,end+1-(n in (5,10))):
                title=str(r-header).zfill(2)
                if n in (6,9):
                    title+= ' · '+value(f'B{header}')+' · '+value(f'B{r}')
                group(title)
                for col in cols:
                    field(f'{col}{r}',value(f'{col}{header}') or {'C':'Clave','H':'Meta'}[col])
        sections.append(dict(title=value(f'B{start}'),groups=[g for g in groups if g['fields']]))
    forms.append(dict(name=sheet.title, title=value('D3'), sections=sections))
print(json.dumps(forms,ensure_ascii=False,indent=1))
