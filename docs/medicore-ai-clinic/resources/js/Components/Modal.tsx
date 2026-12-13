import React from 'react';
import { X } from 'lucide-react';

export default function Modal({ open, title, onClose, children, footer }: {
  open: boolean; title: string; onClose: () => void; children: React.ReactNode; footer?: React.ReactNode;
}) {
  if (!open) return null;
  return <div className="modal-backdrop" onMouseDown={(e) => e.target === e.currentTarget && onClose()}>
    <div className="modal">
      <div className="flex items-center justify-between border-b border-slate-100 px-5 py-4">
        <h3 className="font-bold text-slate-800">{title}</h3>
        <button className="btn btn-ghost" onClick={onClose} aria-label="Fermer"><X size={18}/></button>
      </div>
      <div className="p-5">{children}</div>
      {footer && <div className="border-t border-slate-100 px-5 py-4">{footer}</div>}
    </div>
  </div>;
}
