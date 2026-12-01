<div class="m-2 rounded-xl border border-gray-200 bg-white shadow-sm">

    <div class="p-6">

        <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">

            <div class="flex-1">

                <h2 class="text-lg font-semibold text-gray-900">
                    AI Integrations
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Connect Claude, ChatGPT, Cursor, and other OAuth-compatible AI tools securely to your {{ config('branding.name') }} account.
                </p>

                <div class="mt-5 flex flex-wrap items-center gap-3">

                    @if($oauthClient)

                        <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                            ● OAuth Application Active
                        </span>

                    @else

                        <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                            ● No OAuth Application
                        </span>

                    @endif

                </div>

                @if($oauthClient)

                    <dl class="mt-5 grid gap-3 sm:grid-cols-2">

                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">
                                Client ID
                            </dt>

                            <dd class="mt-1 rounded-lg bg-gray-50 px-3 py-2 font-mono text-xs break-all">
                                {{ $oauthClient->id }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">
                                Application
                            </dt>

                            <dd class="mt-1 rounded-lg bg-gray-50 px-3 py-2 text-sm">
                                {{ $oauthClient->name }}
                            </dd>
                        </div>

                    </dl>

                @endif

            </div>

            <div>

                <form method="POST"
                      action="{{ route('profile.mcp.token.toggle', ['locale' => app()->getLocale()]) }}"
                      x-data="{ loading: false }">

                    @csrf
                    @method('PATCH')

                    @if(!$oauthClient)

                        <button
                            type="submit"
                            :disabled="loading"
                         
                            class="inline-flex items-center rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-teal-700 disabled:opacity-50">

                         <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
</svg>


                            <span x-show="!loading">
                                Create OAuth Application
                            </span>

                            <span x-show="loading">
                                Creating...
                            </span>

                        </button>

                    @else

                        <button
                            type="submit"
                            :disabled="loading"
                            @click="
                                if(confirm('Regenerate your OAuth credentials? Existing integrations must be updated with the new Client Secret.')){
                                    loading=true;
                                                $el.form.submit();
                                }else{
                                    $event.preventDefault();
                                }
                            "
                            class="inline-flex items-center rounded-lg border border-amber-300 bg-amber-50 px-5 py-2.5 text-sm font-medium text-amber-700 hover:bg-amber-100 disabled:opacity-50">

                           <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
</svg>


                            <span x-show="!loading">
                                Regenerate Secret
                            </span>

                            <span x-show="loading">
                                Regenerating...
                            </span>

                        </button>

                    @endif

                </form>

            </div>

        </div>

    </div>

    @if(session()->has('client'))

        @php($client = session('client'))

        <div
            x-data="{
                copied:false,
                secret:@js($client['client_secret'])
            }"
            class="border-t border-amber-200 bg-amber-50 p-6">

            <h3 class="font-semibold text-amber-900">
                OAuth Application Created
            </h3>

            <p class="mt-1 text-sm text-amber-700">
                Your Client Secret is shown only once. Copy it now and store it securely.
            </p>

            <div class="mt-4 flex gap-2">

                <input
                    readonly
                    x-model="secret"
                    class="flex-1 rounded-lg border bg-white px-3 py-2 font-mono text-xs">

                <button
                    type="button"
                    class="rounded-lg bg-teal-600 px-4 py-2 text-sm text-white hover:bg-teal-700"
                    @click="
                        navigator.clipboard.writeText(secret);
                        copied=true;
                        setTimeout(()=>copied=false,2000);
                    ">
                    Copy
                </button>

            </div>

            <p x-show="copied"
               class="mt-2 text-sm text-green-600">
                ✓ Client Secret copied.
            </p>

        </div>

    @endif

    <div class="border-t bg-blue-50 p-6">

        <h3 class="font-semibold text-blue-900">
            Quick Setup
        </h3>

        <ol class="mt-4 space-y-4 text-sm text-blue-800">

            <li>
                <strong>1.</strong> Create your OAuth Application above.
            </li>

            <li>
                <strong>2.</strong> Configure your AI tool using this MCP endpoint.

                <div
                    x-data="{ copied:false }"
                    class="mt-2 flex gap-2">

                    <input
                        readonly
                        value="{{ url('/api/mcp') }}/"
                        class="flex-1 rounded-lg border bg-white px-3 py-2 font-mono text-xs">

                    <button
                        type="button"
                        class="rounded-lg bg-blue-600 px-3 py-2 text-white hover:bg-blue-700"
                        @click="
                            navigator.clipboard.writeText(@js(url('/api/mcp').'/'));
                            copied=true;
                            setTimeout(()=>copied=false,2000);
                        ">
                        Copy
                    </button>

                </div>

            </li>

            <li>
                <strong>3.</strong> Use your <strong>Client ID</strong> and the generated <strong>Client Secret</strong>.
            </li>

            <li>
                <strong>4.</strong> Complete the OAuth authorization flow when prompted.
            </li>

            <li>
                <strong>5.</strong> Your AI assistant can now securely access only your {{ config('branding.name') }} account using the permissions you grant.
            </li>

        </ol>

    </div>

</div>