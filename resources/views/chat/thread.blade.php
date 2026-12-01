<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <a href="{{ $backUrl }}" class="text-sm underline">← Back</a>
        <h1 class="text-xl font-bold mt-2 mb-3">{{ $title }}</h1>

        <div id="chat-box" class="bg-white rounded shadow p-4 h-96 overflow-y-auto space-y-2"></div>

        <form id="chat-form" method="POST" action="{{ $sendUrl }}" class="mt-3 flex gap-2">
            @csrf
            <input name="body" maxlength="2000" required autocomplete="off" placeholder="Write a message…" class="border rounded flex-1">
            <button class="bg-gray-900 text-white rounded px-4 py-2 text-sm">Send</button>
        </form>
    </div>

    <script>
        (function () {
            const box = document.getElementById('chat-box');
            const form = document.getElementById('chat-form');
            const input = form.querySelector('input[name="body"]');
            const token = form.querySelector('input[name="_token"]').value;
            const pollUrl = @json($pollUrl);
            let last = '';
            let first = true;

            function render(items, forceScroll) {
                const signature = JSON.stringify(items);
                if (signature === last) return;
                last = signature;

                const nearBottom = box.scrollHeight - box.scrollTop - box.clientHeight < 60;
                box.innerHTML = '';

                if (!items.length) {
                    const empty = document.createElement('p');
                    empty.className = 'text-sm text-gray-500';
                    empty.textContent = 'No messages yet.';
                    box.appendChild(empty);
                    return;
                }

                items.forEach(function (m) {
                    const row = document.createElement('div');
                    row.className = 'flex ' + (m.mine ? 'justify-end' : 'justify-start');

                    const bubble = document.createElement('div');
                    bubble.className = 'max-w-[75%] rounded px-3 py-2 ' + (m.mine ? 'bg-gray-900 text-white' : 'bg-gray-100');

                    const who = document.createElement('p');
                    who.className = 'text-xs opacity-70';
                    who.textContent = m.name + ' · ' + m.time;

                    const text = document.createElement('p');
                    text.className = 'whitespace-pre-line break-words';
                    text.textContent = m.body;

                    bubble.appendChild(who);
                    bubble.appendChild(text);
                    row.appendChild(bubble);
                    box.appendChild(row);
                });

                if (first || forceScroll || nearBottom) box.scrollTop = box.scrollHeight;
                first = false;
            }

            async function refresh(forceScroll) {
                try {
                    const response = await fetch(pollUrl, { headers: { 'Accept': 'application/json' } });
                    if (response.ok) render(await response.json(), forceScroll);
                } catch (e) { }
            }

            form.addEventListener('submit', async function (event) {
                event.preventDefault();
                const body = input.value.trim();
                if (!body) return;
                input.value = '';
                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ body: body })
                    });
                    if (!response.ok) throw new Error('send failed');
                    await refresh(true);
                } catch (e) {
                    input.value = body;
                }
            });

            render(@json($initial), true);
            setInterval(refresh, 5000);
        })();
    </script>
</x-app-layout>