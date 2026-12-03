<section class="participant-groups" aria-labelledby="participant-groups-title">
    <div class="container">
        <div class="participant-groups-heading">
            <div>
                <h2 id="participant-groups-title">Kelompokmu.</h2>
                <p>Teman bertumbuh dan tim pendamping dalam perjalananmu.</p>
            </div>
            <p class="participant-category">Kategori Anda <strong>{{ auth()->user()->participantCategoryLabel() }}</strong></p>
        </div>

        <div class="participant-group-list">
            @forelse($participantGroups as $group)
                <details class="participant-group" @if($loop->first) open @endif>
                    <summary>
                        <span>{{ $group->name }}</span>
                        <small>{{ $group->members->count() }} anggota</small>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <div class="participant-group-body">
                        @if($group->description)
                            <p class="participant-group-description">{{ $group->description }}</p>
                        @endif
                        <dl class="participant-group-roster">
                            @foreach(\App\Models\User::PARTICIPANT_CATEGORIES as $category => $label)
                                @php($members = $group->members->where('participant_category', $category))
                                @if($members->isNotEmpty())
                                    <div class="participant-group-role">
                                        <dt>{{ $label }} <span>{{ $members->count() }}</span></dt>
                                        <dd>
                                            <ul>
                                                @foreach($members as $member)
                                                    <li>{{ $member->name }} @if($member->id === auth()->id()) <small>(Anda)</small> @endif</li>
                                                @endforeach
                                            </ul>
                                        </dd>
                                    </div>
                                @endif
                            @endforeach
                        </dl>
                    </div>
                </details>
            @empty
                <div class="participant-group-empty">
                    <h3>Belum ada kelompok</h3>
                    <p>Admin akan menentukan kelompokmu. Kamu tetap dapat membuka kelas yang sudah diberikan.</p>
                </div>
            @endforelse
        </div>
        <p class="participant-groups-note">Kategori dan keanggotaan kelompok diatur oleh admin. Kamu bisa mengikuti lebih dari satu kelompok.</p>
    </div>
</section>
