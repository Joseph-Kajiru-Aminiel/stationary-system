@props(['tone'=>'slate'])
@php
$tones=['slate'=>'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300','blue'=>'bg-lavender text-primary dark:bg-primary/20 dark:text-lavender','primary'=>'bg-lavender text-primary','green'=>'bg-success/10 text-success','paid'=>'bg-success/10 text-success','partial'=>'bg-warning/10 text-warning','unpaid'=>'bg-danger/10 text-danger','cancelled'=>'bg-slate-100 text-slate-600','orange'=>'bg-warning/10 text-warning','red'=>'bg-danger/10 text-danger'];
@endphp
<span {{ $attributes->merge(['class'=>'inline-flex rounded-full px-2.5 py-1 text-xs font-bold '.$tones[$tone]]) }}>{{ $slot }}</span>
