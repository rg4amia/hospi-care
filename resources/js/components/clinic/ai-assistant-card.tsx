import { Bot, Send } from 'lucide-react';
import { useState } from 'react';
import { Panel } from '@/components/clinic/panel';

const suggestions = [
    'Résumer un patient',
    'Suggérer un diagnostic',
    'Vérifier une interaction',
];

export function AiAssistantCard({ greetingName }: { greetingName: string }) {
    const [message, setMessage] = useState('');

    return (
        <Panel
            title="Assistant IA"
            description="En ligne"
            contentClassName="flex flex-col gap-4"
        >
            <div className="flex items-start gap-2">
                <span className="flex size-8 shrink-0 items-center justify-center rounded-full bg-secondary text-secondary-foreground">
                    <Bot className="size-4" />
                </span>
                <p className="rounded-xl rounded-tl-none border bg-secondary/60 px-3 py-2 text-xs text-foreground">
                    Bonjour {greetingName} 👋
                    <br />
                    Comment puis-je vous aider aujourd’hui ?
                </p>
            </div>
            <div className="flex flex-wrap gap-2">
                {suggestions.map((suggestion) => (
                    <button
                        key={suggestion}
                        type="button"
                        onClick={() => setMessage(suggestion)}
                        className="rounded-lg bg-secondary px-3 py-1.5 text-xs font-medium text-secondary-foreground hover:bg-secondary/70"
                    >
                        {suggestion}
                    </button>
                ))}
            </div>
            <form
                onSubmit={(event) => event.preventDefault()}
                className="mt-auto flex items-center gap-2 rounded-xl border px-3 py-2"
            >
                <input
                    value={message}
                    onChange={(event) => setMessage(event.target.value)}
                    placeholder="Posez votre question…"
                    className="flex-1 bg-transparent text-xs outline-none placeholder:text-muted-foreground"
                />
                <button
                    type="submit"
                    className="text-primary"
                    aria-label="Envoyer"
                >
                    <Send className="size-4" />
                </button>
            </form>
            <p className="text-[10px] text-muted-foreground">
                Aide à la décision uniquement, sous validation d’un professionnel
                de santé.
            </p>
        </Panel>
    );
}
